<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Services\TrackingService;
use App\Services\ExceptionService;

class ShipmentController extends Controller
{
    private const CUSTOMER_VERIFICATION_MINUTES = 30;

    private function role(): string
    {
        return strtolower(auth()->user()->role?->name ?? '');
    }

    private function isOperationalUser(): bool
    {
        return in_array($this->role(), ['admin', 'operator'], true);
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        return $digits;
    }

    private function ensureShipmentAccess(Shipment $shipment): void
    {
        if ($this->isOperationalUser()) {
            return;
        }

        abort_unless($this->role() === 'customer', 403);

        $verifiedAt = session(
            'customer_shipment_access.' . $shipment->id
        );

        if (!$verifiedAt) {
            abort(403, 'Silakan verifikasi nomor resi terlebih dahulu.');
        }

        $expired = now()->timestamp - (int) $verifiedAt
            > self::CUSTOMER_VERIFICATION_MINUTES * 60;

        if ($expired) {
            session()->forget('customer_shipment_access.' . $shipment->id);

            abort(403, 'Verifikasi telah kedaluwarsa. Silakan verifikasi kembali.');
        }
    }

    public function index(Request $request)
    {
        $role = $this->role();

        abort_unless(
            in_array($role, ['admin', 'operator', 'customer'], true),
            403
        );

        $query = Shipment::with([
            'sender', 'recipient', 'carrier', 'origin', 'destination',
        ]);

        if ($role === 'customer') {
            $query->whereRaw('1 = 0');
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
        }

        $shipments = $query->latest()->paginate(10)->withQueryString();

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

    public function verifyCustomerTracking(Request $request)
    {
        abort_unless($this->role() === 'customer', 403);

        $data = $request->validate([
            'tracking_number' => ['required', 'string', 'max:100'],
            'recipient_phone' => ['required', 'string', 'max:30'],
        ]);

        $shipment = Shipment::with('recipient')
            ->where('tracking_number', trim($data['tracking_number']))
            ->first();

        $providedPhone = $this->normalizePhone($data['recipient_phone']);
        $storedPhone = $this->normalizePhone($shipment?->recipient?->phone);

        $phoneMatches = $storedPhone !== ''
            && $providedPhone !== ''
            && hash_equals($storedPhone, $providedPhone);

        if (!$shipment || !$phoneMatches) {
            return back()
                ->withErrors([
                    'verification' => 'Nomor resi atau nomor telepon penerima tidak cocok.',
                ])
                ->withInput([
                    'tracking_number' => $data['tracking_number'],
                ]);
        }

        session()->put(
            'customer_shipment_access.' . $shipment->id,
            now()->timestamp
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Verifikasi berhasil. Informasi pengiriman dapat dilihat.');
    }

    public function create()
    {
        abort_unless($this->isOperationalUser(), 403);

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
        abort_unless($this->isOperationalUser(), 403);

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
            ->with(
                'success',
                'Shipment berhasil ditambahkan. Tracking Number: '
                    . $shipment->tracking_number
                    . '. Tahapan perjalanan awal dibuat otomatis.'
            );
    }

    /**
     * Menghapus shipment untuk Admin dan Operator.
     */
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

                // Mengikuti mekanisme penghapusan Shipment yang digunakan API.
                $lockedShipment->delete();
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('shipments.index')
                ->withErrors(['delete' => $e->getMessage()]);
        }

        return redirect()->route('shipments.index')
            ->with(
                'success',
                "Shipment {$trackingNumber} berhasil dihapus."
            );
    }

    public function show(Shipment $shipment)
    {
        $this->ensureShipmentAccess($shipment);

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
        abort_unless($this->isOperationalUser(), 403);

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

        app(TrackingService::class)->addEvent(
            $shipment,
            $data,
            $request->user()
        );

        return redirect()->route('shipments.show', $shipment)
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

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil ditambahkan.');
    }

    public function investigateException(
        Request $request,
        Shipment $shipment,
        $exception
    ) {
        abort_unless($this->isOperationalUser(), 403);

        $exceptionRecord = $shipment->exceptions()
            ->findOrFail($exception);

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

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Exception berhasil diubah menjadi INVESTIGATING.');
    }

    public function resolveException(
        Request $request,
        Shipment $shipment,
        $exception
    ) {
        abort_unless($this->isOperationalUser(), 403);

        $exceptionRecord = $shipment->exceptions()
            ->findOrFail($exception);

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

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception berhasil diselesaikan.');
    }
}
