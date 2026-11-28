<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with([
            'sender', 'recipient', 'carrier', 'origin', 'destination',
        ]);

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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->paginate(10)->withQueryString();

        $trackingNumber = trim($request->input('tracking_number', ''));
        $trackingSearched = $request->filled('tracking_number');
        $trackedShipment = null;
        $trackingEvents = collect();

        if ($trackingSearched && $trackingNumber !== '') {
            $trackedShipment = Shipment::with([
                'sender', 'recipient', 'carrier', 'origin',
                'destination', 'items',
            ])->where('tracking_number', $trackingNumber)->first();

            if ($trackedShipment) {
                $trackingEvents = DB::table('shipment_events')
                    ->where('shipment_id', $trackedShipment->id)
                    ->orderBy('event_time')
                    ->orderBy('id')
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

    public function create()
    {
        $customers = DB::table('customers')->orderBy('name')->get();
        $carriers = DB::table('carriers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $locations = DB::table('locations')->orderBy('name')->get();

        return view('shipments.create', compact(
            'customers', 'carriers', 'locations'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sender_id' => ['required', 'exists:customers,id'],
            'recipient_id' => [
                'required', 'different:sender_id', 'exists:customers,id',
            ],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => [
                'required', 'different:origin_location_id', 'exists:locations,id',
            ],
            'transport_mode' => ['required', 'string', 'max:50'],
            'package_description' => ['nullable', 'string'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'shipped_at' => ['nullable', 'date'],
            'estimated_delivery_at' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_name' => ['required', 'string', 'max:255'],
            'items.*.cargo_type' => ['nullable', 'string', 'max:255'],
            'items.*.description' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.weight' => ['nullable', 'numeric', 'min:0'],
            'items.*.volume' => ['nullable', 'numeric', 'min:0'],
        ]);

        $shipment = DB::transaction(function () use ($data) {
            do {
                $trackingNumber = 'CT-' . now()->format('Ymd')
                    . '-' . Str::upper(Str::random(6));
            } while (Shipment::where('tracking_number', $trackingNumber)->exists());

            $totalWeight = collect($data['items'])->sum(function ($item) {
                return (float) ($item['weight'] ?? 0) * (int) $item['quantity'];
            });

            $itemDescriptions = collect($data['items'])->map(function ($item) {
                return $item['item_name'] . ' (Qty: ' . $item['quantity'] . ')';
            })->implode(', ');

            $shipment = Shipment::create([
                'tracking_number' => $trackingNumber,
                'sender_id' => $data['sender_id'],
                'recipient_id' => $data['recipient_id'],
                'carrier_id' => $data['carrier_id'] ?? null,
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'transport_mode' => $data['transport_mode'],
                'status' => 'CREATED',
                'package_description' => $data['package_description'] ?? $itemDescriptions,
                'weight' => $data['weight'] ?? $totalWeight,
                'declared_value' => $data['declared_value'] ?? null,
                'currency' => strtoupper($data['currency']),
                'shipped_at' => $data['shipped_at'] ?? null,
                'estimated_delivery_at' => $data['estimated_delivery_at'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $shipment->items()->create([
                    'item_name' => $item['item_name'],
                    'cargo_type' => $item['cargo_type'] ?? null,
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'weight' => $item['weight'] ?? null,
                    'volume' => $item['volume'] ?? null,
                ]);
            }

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

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Shipment berhasil ditambahkan. Tracking Number: '
                . $shipment->tracking_number);
    }

    public function show(Shipment $shipment)
    {
        $shipment->load([
            'sender', 'recipient', 'carrier', 'origin', 'destination',
            'legs', 'events.location', 'events.updatedBy', 'exceptions', 'items',
        ]);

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
        $locations = \App\Models\Location::orderBy('name')->get();

        return view('shipments.show', compact(
            'shipment', 'allowedNextStatuses', 'locations'
        ));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT',
                    'DELAYED', 'DELIVERED', 'CANCELLED',
                ]),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $shipment) {
            $updates = [
                'status' => $data['status'],
                'updated_at' => now(),
            ];

            if ($data['status'] === 'PICKED_UP' && !$shipment->shipped_at) {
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

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Status shipment berhasil diperbarui.');
    }

    public function storeException(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'type' => [
                'required',
                Rule::in([
                    'CUSTOMS_HOLD',
                    'WEATHER_DELAY',
                    'PORT_CONGESTION',
                    'DAMAGED',
                    'MISROUTED',
                    'DOCUMENTATION_ISSUE',
                ]),
            ],
            'severity' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'description' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($data, $shipment) {
            $now = now();

            $eventId = DB::table('shipment_events')->insertGetId([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => null,
                'updated_by' => auth()->id(),
                'status' => $shipment->status,
                'description' => 'Shipment exception reported: ' . $data['description'],
                'event_time' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('shipment_exceptions')->insert([
                'shipment_id' => $shipment->id,
                'shipment_event_id' => $eventId,
                'type' => $data['type'],
                'severity' => $data['severity'],
                'status' => 'open',
                'description' => $data['description'],
                'resolved_by' => null,
                'resolved_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil ditambahkan.');
    }

    public function investigateException(
        Request $request,
        Shipment $shipment,
        $exception
    ) {
        $exceptionRecord = DB::table('shipment_exceptions')
            ->where('id', $exception)
            ->where('shipment_id', $shipment->id)
            ->first();

        abort_if(!$exceptionRecord, 404);

        if ($exceptionRecord->status !== 'open') {
            return back()->withErrors([
                'exception' => 'Hanya exception berstatus OPEN yang dapat mulai ditangani.',
            ]);
        }

        DB::transaction(function () use ($exceptionRecord, $shipment) {
            $now = now();

            DB::table('shipment_exceptions')
                ->where('id', $exceptionRecord->id)
                ->where('shipment_id', $shipment->id)
                ->update([
                    'status' => 'investigating',
                    'updated_at' => $now,
                ]);

            DB::table('shipment_events')->insert([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => null,
                'updated_by' => auth()->id(),
                'status' => $shipment->status,
                'description' => 'Shipment exception is now under investigation: '
                    . $exceptionRecord->description,
                'event_time' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Exception berhasil diubah menjadi INVESTIGATING.');
    }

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

        if ($exceptionRecord->status !== 'investigating') {
            return back()->withErrors([
                'exception' => 'Exception harus berstatus INVESTIGATING sebelum diselesaikan.',
            ]);
        }

        DB::transaction(function () use ($exceptionRecord, $shipment) {
            $now = now();

            DB::table('shipment_exceptions')
                ->where('id', $exceptionRecord->id)
                ->where('shipment_id', $shipment->id)
                ->update([
                    'status' => 'resolved',
                    'resolved_by' => auth()->id(),
                    'resolved_at' => $now,
                    'updated_at' => $now,
                ]);

            DB::table('shipment_events')->insert([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => null,
                'updated_by' => auth()->id(),
                'status' => $shipment->status,
                'description' => 'Shipment exception resolved: '
                    . $exceptionRecord->description,
                'event_time' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil diselesaikan.');
    }
}