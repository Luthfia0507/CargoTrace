<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Models\ShipmentException;
use App\Models\Customer;
use App\Models\Carrier;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    private array $transitions = [
        'CREATED' => ['BOOKED', 'CANCELLED'],
        'BOOKED' => ['PICKED_UP', 'DELAYED', 'CANCELLED'],
        'PICKED_UP' => ['IN_TRANSIT', 'DELAYED'],
        'IN_TRANSIT' => ['DELIVERED', 'DELAYED'],
        'DELAYED' => ['IN_TRANSIT', 'CANCELLED'],
        'DELIVERED' => [],
        'CANCELLED' => [],
    ];

    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Shipment::with([
            'sender', 'recipient', 'carrier', 'origin', 'destination'
        ]);

        if ($user->role && $user->role->name === 'customer') {
            $customer = $user->customer;

            if (!$customer) {
                abort(403, 'Akun customer belum terhubung dengan data customer.');
            }

            $query->where(function ($q) use ($customer) {
                $q->where('sender_id', $customer->id)
                  ->orWhere('recipient_id', $customer->id);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhereHas('sender', fn ($c) => $c->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('recipient', fn ($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = $query->latest()->paginate(10)->withQueryString();

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.create', compact('customers', 'carriers', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_id' => ['required', 'exists:customers,id'],
            'recipient_id' => ['required', 'exists:customers,id'],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => ['required', 'exists:locations,id'],
            'transport_mode' => ['required', 'in:sea,air,land'],
            'package_description' => ['nullable', 'string', 'max:1000'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'estimated_delivery_at' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        if ($validated['origin_location_id'] == $validated['destination_location_id']) {
            return back()->withInput()->withErrors([
                'destination_location_id' => 'Lokasi asal dan tujuan tidak boleh sama.'
            ]);
        }

        do {
            $trackingNumber = 'CT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Shipment::where('tracking_number', $trackingNumber)->exists());

        $shipment = Shipment::create([
            'tracking_number' => $trackingNumber,
            'sender_id' => $validated['sender_id'],
            'recipient_id' => $validated['recipient_id'],
            'carrier_id' => $validated['carrier_id'] ?? null,
            'origin_location_id' => $validated['origin_location_id'],
            'destination_location_id' => $validated['destination_location_id'],
            'transport_mode' => $validated['transport_mode'],
            'status' => 'CREATED',
            'package_description' => $validated['package_description'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'declared_value' => $validated['declared_value'] ?? null,
            'currency' => strtoupper($validated['currency']),
            'estimated_delivery_at' => $validated['estimated_delivery_at'] ?? null,
        ]);

        ShipmentEvent::create([
            'shipment_id' => $shipment->id,
            'updated_by' => auth()->id(),
            'status' => 'CREATED',
            'description' => 'Shipment berhasil dibuat dan terdaftar di CargoTrace.',
            'event_time' => now(),
        ]);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Shipment berhasil dibuat. Tracking Number: ' . $trackingNumber);
    }

    public function show(Shipment $shipment)
    {
        $user = auth()->user();

        if ($user->role && $user->role->name === 'customer') {
            $customer = $user->customer;

            if (
                !$customer ||
                ($shipment->sender_id != $customer->id &&
                 $shipment->recipient_id != $customer->id)
            ) {
                abort(403, 'Anda tidak memiliki akses ke shipment ini.');
            }
        }

        $shipment->load([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
            'legs',
            'events.location',
            'events.updatedBy',
            'exceptions.resolvedBy',
        ]);

        $currentStatus = strtoupper($shipment->status);
        $allowedNextStatuses = $this->transitions[$currentStatus] ?? [];

        $locations = Location::orderBy('name')->get();

        return view('shipments.show', compact(
            'shipment',
            'allowedNextStatuses',
            'locations'
        ));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:BOOKED,PICKED_UP,IN_TRANSIT,DELAYED,DELIVERED,CANCELLED'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $currentStatus = strtoupper($shipment->status);
        $nextStatus = $validated['status'];
        $allowed = $this->transitions[$currentStatus] ?? [];

        if (!in_array($nextStatus, $allowed, true)) {
            return back()->withErrors([
                'status' => "Perubahan status dari {$currentStatus} ke {$nextStatus} tidak diperbolehkan."
            ]);
        }

        $shipment->status = $nextStatus;

        if ($nextStatus === 'DELIVERED') {
            $shipment->delivered_at = now();
        }

        $shipment->save();

        ShipmentEvent::create([
            'shipment_id' => $shipment->id,
            'location_id' => $validated['location_id'] ?? null,
            'updated_by' => auth()->id(),
            'status' => $nextStatus,
            'description' => $validated['description'] ?? 'Status shipment diperbarui menjadi ' . $nextStatus . '.',
            'event_time' => now(),
        ]);

        return back()->with('success', 'Status shipment berhasil diperbarui.');
    }

    public function storeException(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'max:50'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        ShipmentException::create([
            'shipment_id' => $shipment->id,
            'type' => $validated['type'],
            'severity' => $validated['severity'],
            'status' => 'open',
            'description' => $validated['description'],
        ]);

        return back()->with('success', 'Shipment exception berhasil dicatat.');
    }

    public function resolveException(
        Shipment $shipment,
        ShipmentException $exception
    ) {
        if ($exception->shipment_id != $shipment->id) {
            abort(404);
        }

        if ($exception->status !== 'open') {
            return back()->withErrors([
                'exception' => 'Exception ini sudah diselesaikan.'
            ]);
        }

        $exception->update([
            'status' => 'resolved',
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Exception berhasil diselesaikan.');
    }
}
