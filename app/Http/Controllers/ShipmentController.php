<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    /**
     * Display shipment list and tracking search.
     */
    public function index(Request $request)
    {
        $query = Shipment::with([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
        ]);

        // General shipment search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhereHas('sender', function ($sender) use ($search) {
                        $sender->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('recipient', function ($recipient) use ($search) {
                        $recipient->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Tracking search
        $trackingNumber = trim($request->input('tracking_number', ''));

        $trackingSearched = $request->filled('tracking_number');
        $trackedShipment = null;
        $trackingEvents = collect();

        if ($trackingSearched && $trackingNumber !== '') {
            $trackedShipment = Shipment::with([
                'sender',
                'recipient',
                'carrier',
                'origin',
                'destination',
            ])
                ->where('tracking_number', $trackingNumber)
                ->first();

            if ($trackedShipment) {
                $trackingEvents = DB::table('shipment_events')
                    ->where('shipment_id', $trackedShipment->id)
                    ->orderBy('event_time', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }
        }

        return view('shipments.index', compact(
            'shipments',
            'trackingNumber',
            'trackingSearched',
            'trackedShipment',
            'trackingEvents'
        ));
    }

    /**
     * Show shipment creation form.
     */
    public function create()
    {
        $customers = DB::table('customers')
            ->orderBy('name')
            ->get();

        $carriers = DB::table('carriers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $locations = DB::table('locations')
            ->orderBy('name')
            ->get();

        return view('shipments.create', compact(
            'customers',
            'carriers',
            'locations'
        ));
    }

    /**
     * Store a new shipment.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'sender_id' => [
                'required',
                'exists:customers,id',
            ],
            'recipient_id' => [
                'required',
                'different:sender_id',
                'exists:customers,id',
            ],
            'carrier_id' => [
                'nullable',
                'exists:carriers,id',
            ],
            'origin_location_id' => [
                'required',
                'exists:locations,id',
            ],
            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],
            'transport_mode' => [
                'required',
                'string',
                'max:50',
            ],
            'package_description' => [
                'nullable',
                'string',
            ],
            'weight' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'declared_value' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'currency' => [
                'required',
                'string',
                'size:3',
            ],
            'shipped_at' => [
                'nullable',
                'date',
            ],
            'estimated_delivery_at' => [
                'nullable',
                'date',
            ],
        ]);

        $shipment = DB::transaction(function () use ($data) {

            // Generate unique tracking number
            do {
                $trackingNumber = 'CT-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6));
            } while (
                Shipment::where('tracking_number', $trackingNumber)->exists()
            );

            $shipment = Shipment::create([
                'tracking_number' => $trackingNumber,
                'sender_id' => $data['sender_id'],
                'recipient_id' => $data['recipient_id'],
                'carrier_id' => $data['carrier_id'] ?? null,
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'transport_mode' => $data['transport_mode'],
                'status' => 'CREATED',
                'package_description' => $data['package_description'] ?? null,
                'weight' => $data['weight'] ?? null,
                'declared_value' => $data['declared_value'] ?? null,
                'currency' => strtoupper($data['currency']),
                'shipped_at' => $data['shipped_at'] ?? null,
                'estimated_delivery_at' => $data['estimated_delivery_at'] ?? null,
            ]);

            // Record initial shipment event
            DB::table('shipment_events')->insert([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => $data['origin_location_id'],
                'updated_by' => auth()->id(),
                'status' => 'CREATED',
                'description' => 'Shipment successfully created.',
                'event_time' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $shipment;
        });

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment berhasil ditambahkan. Tracking Number: ' . $shipment->tracking_number);
    }

    /**
     * Display shipment details.
     */
    public function show(Shipment $shipment)
    {
        $shipment->load([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
            'legs',
            'events.location',
            'events.updatedBy',
            'exceptions',
        ]);

        // Alur perubahan status pengiriman
        $statusTransitions = [
            'CREATED' => ['BOOKED', 'CANCELLED'],
            'BOOKED' => ['PICKED_UP', 'CANCELLED'],
            'PICKED_UP' => ['IN_TRANSIT', 'DELAYED'],
            'IN_TRANSIT' => ['DELAYED', 'DELIVERED'],
            'DELAYED' => ['IN_TRANSIT', 'DELIVERED'],
            'DELIVERED' => [],
            'CANCELLED' => [],
        ];

        $currentStatus = strtoupper($shipment->status);

        $allowedNextStatuses = $statusTransitions[$currentStatus] ?? [];

        // Ambil daftar lokasi untuk form update status
        $locations = \App\Models\Location::orderBy('name')->get();

        return view('shipments.show', compact(
            'shipment',
            'allowedNextStatuses',
            'locations'
        ));
    }

    /**
     * Update shipment status.
     */
    public function updateStatus(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'CREATED',
                    'BOOKED',
                    'PICKED_UP',
                    'IN_TRANSIT',
                    'DELAYED',
                    'DELIVERED',
                    'CANCELLED',
                ]),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($data, $shipment) {

            $updates = [
                'status' => $data['status'],
                'updated_at' => now(),
            ];

            if (
                $data['status'] === 'PICKED_UP'
                && !$shipment->shipped_at
            ) {
                $updates['shipped_at'] = now();
            }

            if ($data['status'] === 'DELIVERED') {
                $updates['delivered_at'] = now();
            }

            $shipment->update($updates);

            DB::table('shipment_events')->insert([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => null,
                'updated_by' => auth()->id(),
                'status' => $data['status'],
                'description' => $data['description']
                    ?? 'Shipment status updated to ' . $data['status'],
                'event_time' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Status shipment berhasil diperbarui.');
    }

    /**
     * Create a shipment exception.
     */
    public function storeException(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'type' => [
                'required',
                'string',
                'max:100',
            ],
            'severity' => [
                'required',
                Rule::in([
                    'low',
                    'medium',
                    'high',
                    'critical',
                ]),
            ],
            'description' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($data, $shipment) {

            // Record exception event
            $eventId = DB::table('shipment_events')->insertGetId([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => null,
                'updated_by' => auth()->id(),
                'status' => $shipment->status,
                'description' => 'Shipment exception: ' . $data['description'],
                'event_time' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Save exception
            DB::table('shipment_exceptions')->insert([
                'shipment_id' => $shipment->id,
                'shipment_event_id' => $eventId,
                'type' => $data['type'],
                'severity' => $data['severity'],
                'status' => 'open',
                'description' => $data['description'],
                'resolved_by' => null,
                'resolved_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil ditambahkan.');
    }

    /**
     * Resolve a shipment exception.
     */
    public function resolveException(
        Request $request,
        Shipment $shipment,
        $exception
    ) {
        $exceptionRecord = DB::table('shipment_exceptions')
            ->where('id', $exception)
            ->where('shipment_id', $shipment->id)
            ->first();

        abort_if(!$exceptionRecord, 404);

        if ($exceptionRecord->status === 'resolved') {
            return redirect()
                ->route('shipments.show', $shipment)
                ->with('success', 'Exception ini sudah diselesaikan sebelumnya.');
        }

        DB::transaction(function () use ($exceptionRecord, $shipment) {

            DB::table('shipment_exceptions')
                ->where('id', $exceptionRecord->id)
                ->where('shipment_id', $shipment->id)
                ->update([
                    'status' => 'resolved',
                    'resolved_by' => auth()->id(),
                    'resolved_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::table('shipment_events')->insert([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => null,
                'updated_by' => auth()->id(),
                'status' => $shipment->status,
                'description' => 'Shipment exception has been resolved.',
                'event_time' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil diselesaikan.');
    }
}
