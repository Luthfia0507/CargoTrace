<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Services\TrackingService;
use App\Services\ExceptionService;
use App\Services\NotificationService;
use Carbon\Carbon;

class ShipmentController extends Controller
{
    private function role(): string
    {
        return strtolower(auth()->user()->role?->name ?? '');
    }

    private function isOperationalUser(): bool
    {
        return in_array($this->role(), ['admin', 'operator'], true);
    }

    /**
     * Mengambil ID customer yang terhubung dengan akun login.
     */
    private function customerId(): ?int
    {
        if ($this->role() !== 'customer') {
            return null;
        }

        $id = DB::table('customers')
            ->where('user_id', auth()->id())
            ->value('id');

        return $id ? (int) $id : null;
    }

    /**
     * Daftar shipment.
     * Customer hanya melihat shipment sebagai pengirim atau penerima.
     */
    public function index(Request $request)
    {
        $role = $this->role();

        abort_unless(
            in_array($role, ['admin', 'operator', 'customer'], true),
            403
        );

        $customerId = $this->customerId();

        $query = Shipment::with([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
        ]);

        if ($role === 'customer') {
            if ($customerId) {
                $query->where(function ($q) use ($customerId) {
                    $q->where('sender_id', $customerId)
                        ->orWhere('recipient_id', $customerId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        } else {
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

            if ($request->input('dashboard_filter') === 'in_transit') {
                $query->whereIn('status', ['IN_TRANSIT', 'PICKED_UP']);
            }

            if ($request->input('dashboard_filter') === 'delayed') {
                $query->where(function ($q) {
                    $q->where('status', 'DELAYED')
                        ->orWhere(function ($subQuery) {
                            $subQuery
                                ->whereNotIn('status', ['DELIVERED', 'CANCELLED'])
                                ->whereNotNull('estimated_delivery_at')
                                ->where('estimated_delivery_at', '<', now());
                        });
                });
            }

            if ($request->filled('month')) {
                $month = $request->input('month');

                if (preg_match('/^\d{4}-\d{2}$/', $month)) {
                    try {
                        $date = Carbon::createFromFormat('!Y-m', $month);

                        if ($date && $date->format('Y-m') === $month) {
                            $query->whereYear('created_at', $date->year)
                                ->whereMonth('created_at', $date->month);
                        }
                    } catch (\Throwable $e) {
                        // Abaikan filter bulan tidak valid.
                    }
                }
            }
        }

        $shipments = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $trackingNumber = trim($request->input('tracking_number', ''));
        $trackingSearched = $request->filled('tracking_number');
        $trackedShipment = null;
        $trackingEvents = collect();

        if (
            $this->isOperationalUser() &&
            $trackingSearched &&
            $trackingNumber !== ''
        ) {
            $trackedShipment = Shipment::with([
                'sender',
                'recipient',
                'carrier',
                'origin',
                'destination',
                'items',
            ])
                ->where('tracking_number', $trackingNumber)
                ->first();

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
            'trackingEvents',
            'customerId'
        ));
    }

    public function create()
    {
        abort_unless($this->isOperationalUser(), 403);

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

    public function store(Request $request)
    {
        abort_unless($this->isOperationalUser(), 403);

        $data = $request->validate([
            'sender_id' => ['required', 'exists:customers,id'],
            'recipient_id' => [
                'required',
                'different:sender_id',
                'exists:customers,id',
            ],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],
            'transport_mode' => ['required', 'in:land,sea,air'],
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
            } while (
                Shipment::where('tracking_number', $trackingNumber)->exists()
            );

            $totalWeight = collect($data['items'])->sum(function ($item) {
                return (float) ($item['weight'] ?? 0)
                    * (int) $item['quantity'];
            });

            $itemDescriptions = collect($data['items'])
                ->map(function ($item) {
                    return $item['item_name']
                        . ' (Qty: ' . $item['quantity'] . ')';
                })
                ->implode(', ');

            $shipment = Shipment::create([
                'tracking_number' => $trackingNumber,
                'sender_id' => $data['sender_id'],
                'recipient_id' => $data['recipient_id'],
                'carrier_id' => $data['carrier_id'] ?? null,
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'transport_mode' => $data['transport_mode'],
                'status' => 'CREATED',
                'package_description' => $data['package_description']
                    ?? $itemDescriptions,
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

            DB::table('shipment_legs')->insert([
                'shipment_id' => $shipment->id,
                'carrier_id' => $data['carrier_id'] ?? null,
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'sequence' => 1,
                'transport_mode' => $data['transport_mode'],
                'status' => 'pending',
                'scheduled_departure_at' => null,
                'scheduled_arrival_at' => null,
                'actual_departure_at' => null,
                'actual_arrival_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $eventId = DB::table('shipment_events')->insertGetId([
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

            app(NotificationService::class)->sendToShipmentCustomers(
                $shipment,
                'shipment_created',
                'Pengiriman Baru Dibuat',
                "Pengiriman {$shipment->tracking_number} telah berhasil dibuat dan saat ini berstatus CREATED.",
                [
                    'status' => 'CREATED',
                    'event_id' => $eventId,
                    'tracking_number' => $shipment->tracking_number,
                ]
            );

            return $shipment;
        });

        return redirect()
            ->route('shipments.show', $shipment)
            ->with(
                'success',
                'Shipment berhasil ditambahkan. Tracking Number: '
                    . $shipment->tracking_number
                    . '. Tahapan perjalanan awal dibuat otomatis.'
            );
    }

    public function destroy(Shipment $shipment)
    {
        abort_unless($this->isOperationalUser(), 403);

        $trackingNumber = $shipment->tracking_number;

        try {
            DB::transaction(function () use ($shipment) {
                $lockedShipment = Shipment::whereKey($shipment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (strtoupper($lockedShipment->status) === 'DELIVERED') {
                    throw new \RuntimeException(
                        'Shipment berstatus DELIVERED tidak dapat dihapus.'
                    );
                }

                $lockedShipment->delete();
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('shipments.index')
                ->withErrors(['delete' => $e->getMessage()]);
        }

        return redirect()
            ->route('shipments.index')
            ->with('success', "Shipment {$trackingNumber} berhasil dihapus.");
    }

    public function show(Shipment $shipment)
    {
        if ($this->role() === 'customer') {
            $customerId = $this->customerId();

            abort_unless(
                $customerId &&
                (
                    (int) $shipment->sender_id === $customerId ||
                    (int) $shipment->recipient_id === $customerId
                ),
                403
            );
        } else {
            abort_unless($this->isOperationalUser(), 403);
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
            'exceptions',
            'items',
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
            'shipment',
            'allowedNextStatuses',
            'locations'
        ));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        abort_unless($this->isOperationalUser(), 403);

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
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        app(TrackingService::class)->addEvent(
            $shipment,
            $data,
            $request->user()
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Status shipment berhasil diperbarui.');
    }

    public function storeException(Request $request, Shipment $shipment)
    {
        abort_unless($this->isOperationalUser(), 403);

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

        app(ExceptionService::class)->create(
            $shipment,
            $data,
            $request->user()
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil ditambahkan.');
    }

    public function investigateException(
        Request $request,
        Shipment $shipment,
        $exception
    ) {
        abort_unless($this->isOperationalUser(), 403);

        $exceptionRecord = $shipment->exceptions()->findOrFail($exception);

        if ($exceptionRecord->status !== 'open') {
            return back()->withErrors([
                'exception' => 'Hanya exception berstatus OPEN yang dapat mulai ditangani.',
            ]);
        }

        app(ExceptionService::class)->update(
            $exceptionRecord,
            ['status' => 'investigating'],
            $request->user()
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Exception berhasil diubah menjadi INVESTIGATING.');
    }

    public function resolveException(
        Request $request,
        Shipment $shipment,
        $exception
    ) {
        abort_unless($this->isOperationalUser(), 403);

        $exceptionRecord = $shipment->exceptions()->findOrFail($exception);

        if ($exceptionRecord->status !== 'investigating') {
            return back()->withErrors([
                'exception' => 'Exception harus berstatus INVESTIGATING sebelum diselesaikan.',
            ]);
        }

        app(ExceptionService::class)->update(
            $exceptionRecord,
            ['status' => 'resolved'],
            $request->user()
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil diselesaikan.');
    }
}
