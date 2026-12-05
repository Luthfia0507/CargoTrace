<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\JourneyScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class ShipmentJourneyController extends Controller
{
    private function ensureShipmentAccess(Shipment $shipment): void
    {
        $user = auth()->user();
        $role = strtolower($user->role?->name ?? '');

        if (in_array($role, ['admin', 'operator'], true)) {
            return;
        }

        abort_unless($role === 'customer', 403);

        $customer = $user->customer;

        abort_unless(
            $customer,
            403,
            'Akun Customer belum terhubung dengan data pelanggan.'
        );

        $hasAccess = DB::table('shipments')
            ->where('id', $shipment->id)
            ->where(function ($query) use ($customer) {
                $query->where('sender_id', $customer->id)
                    ->orWhere('recipient_id', $customer->id);
            })
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'Anda tidak memiliki akses ke perjalanan shipment ini.'
        );
    }

    private function ensureOperationalRole(): void
    {
        $role = strtolower(auth()->user()->role?->name ?? '');

        abort_unless(
            in_array($role, ['admin', 'operator'], true),
            403
        );
    }

    public function index(Shipment $shipment)
    {
        $this->ensureShipmentAccess($shipment);

        $legs = $this->getLegs($shipment);

        $routeOrigin = DB::table('locations')
            ->where('id', $shipment->origin_location_id)
            ->first();

        $routeDestination = DB::table('locations')
            ->where('id', $shipment->destination_location_id)
            ->first();

        $role = strtolower(auth()->user()->role?->name ?? '');

        if ($role === 'customer') {
            return view('journeys.customer', compact(
                'shipment',
                'legs',
                'routeOrigin',
                'routeDestination'
            ));
        }

        $locations = DB::table('locations')
            ->orderBy('name')
            ->get();

        $carriers = DB::table('carriers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('journeys.index', compact(
            'shipment',
            'legs',
            'locations',
            'carriers',
            'routeOrigin',
            'routeDestination'
        ));
    }

    public function store(
        Request $request,
        Shipment $shipment,
        JourneyScheduleService $schedule
    ) {
        $this->ensureOperationalRole();

        $data = $this->validateLeg($request, $shipment);

        $lastSequence = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->max('sequence');

        $data['sequence'] = ((int) $lastSequence) + 1;

        unset($data['scheduled_departure_at']);

        $data['shipment_id'] = $shipment->id;
        $data['scheduled_departure_at'] = null;
        $data['scheduled_arrival_at'] = null;
        $data['actual_departure_at'] = null;
        $data['actual_arrival_at'] = null;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::transaction(function () use ($data, $shipment, $schedule) {
            DB::table('shipment_legs')->insert($data);
            $schedule->recalculate($shipment->id);
        });

        return redirect()
            ->route('shipments.journey.index', $shipment)
            ->with(
                'success',
                'Tahapan berhasil ditambahkan. Jadwal otomatis telah dihitung.'
            );
    }

    public function edit(Shipment $shipment, $leg)
    {
        $this->ensureOperationalRole();

        $leg = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->where('id', $leg)
            ->first();

        abort_if(!$leg, 404);

        $locations = DB::table('locations')
            ->orderBy('name')
            ->get();

        $carriers = DB::table('carriers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $editing = true;

        return view('journeys.edit', compact(
            'shipment',
            'leg',
            'locations',
            'carriers',
            'editing'
        ));
    }

    public function update(
        Request $request,
        Shipment $shipment,
        $leg,
        JourneyScheduleService $schedule
    ) {
        $this->ensureOperationalRole();

        $existingLeg = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->where('id', $leg)
            ->first();

        abort_if(!$existingLeg, 404);

        $data = $this->validateLeg(
            $request,
            $shipment,
            $existingLeg->id,
            (int) $existingLeg->sequence
        );

        if ((int) $existingLeg->sequence !== 1) {
            unset($data['scheduled_departure_at']);
        }

        $data['updated_at'] = now();

        DB::transaction(function () use (
            $data,
            $existingLeg,
            $shipment,
            $schedule
        ) {
            DB::table('shipment_legs')
                ->where('id', $existingLeg->id)
                ->update($data);

            $schedule->recalculate($shipment->id);
            $this->syncShipmentStatus($shipment);
        });

        return redirect()
            ->route('shipments.journey.index', $shipment)
            ->with(
                'success',
                'Tahapan berhasil diperbarui dan jadwal telah dihitung ulang.'
            );
    }

    public function destroy(
        Shipment $shipment,
        $leg,
        JourneyScheduleService $schedule
    ) {
        $this->ensureOperationalRole();

        $existingLeg = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->where('id', $leg)
            ->first();

        abort_if(!$existingLeg, 404);

        DB::transaction(function () use (
            $existingLeg,
            $shipment,
            $schedule
        ) {
            DB::table('shipment_legs')
                ->where('id', $existingLeg->id)
                ->delete();

            $legs = DB::table('shipment_legs')
                ->where('shipment_id', $shipment->id)
                ->orderBy('sequence')
                ->get();

            foreach ($legs as $index => $item) {
                DB::table('shipment_legs')
                    ->where('id', $item->id)
                    ->update([
                        'sequence' => $index + 1,
                        'updated_at' => now(),
                    ]);
            }

            $schedule->recalculate($shipment->id);
        });

        return redirect()
            ->route('shipments.journey.index', $shipment)
            ->with(
                'success',
                'Tahapan berhasil dihapus dan jadwal berikutnya diperbarui.'
            );
    }

    private function syncShipmentStatus(Shipment $shipment): void
    {
        $totalLegs = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->count();

        if ($totalLegs === 0) {
            return;
        }

        $incompleteLegs = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->where('status', '!=', 'completed')
            ->count();

        if ($incompleteLegs > 0) {
            return;
        }

        $lastLeg = DB::table('shipment_legs')
            ->where('shipment_id', $shipment->id)
            ->orderByDesc('sequence')
            ->first();

        if (!$lastLeg) {
            return;
        }

        $deliveredAt = $lastLeg->actual_arrival_at ?? now();

        $shipment->update([
            'status' => 'DELIVERED',
            'delivered_at' => $deliveredAt,
        ]);
    }

    private function getLegs(Shipment $shipment)
    {
        return DB::table('shipment_legs as legs')
            ->leftJoin('carriers', 'carriers.id', '=', 'legs.carrier_id')
            ->join('locations as origin', 'origin.id', '=', 'legs.origin_location_id')
            ->join('locations as destination', 'destination.id', '=', 'legs.destination_location_id')
            ->where('legs.shipment_id', $shipment->id)
            ->select(
                'legs.*',
                'carriers.name as carrier_name',
                'origin.name as origin_name',
                'origin.city as origin_city',
                'origin.country as origin_country',
                'origin.latitude as origin_latitude',
                'origin.longitude as origin_longitude',
                'destination.name as destination_name',
                'destination.city as destination_city',
                'destination.country as destination_country',
                'destination.latitude as destination_latitude',
                'destination.longitude as destination_longitude'
            )
            ->orderBy('legs.sequence')
            ->get();
    }

    private function validateLeg(
        Request $request,
        Shipment $shipment,
        ?int $legId = null,
        ?int $sequence = null
    ): array {
        $rules = [
            'transport_mode' => [
                'required',
                Rule::in(['land', 'sea', 'air']),
            ],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'in_transit',
                    'completed',
                    'delayed',
                ]),
            ],
            'actual_departure_at' => ['nullable', 'date'],
            'actual_arrival_at' => [
                'nullable',
                'date',
                'after_or_equal:actual_departure_at',
            ],
        ];

        if ($sequence === 1 || $legId === null) {
            $rules['scheduled_departure_at'] = ['nullable', 'date'];
        }

        return $request->validate($rules);
    }

    public function roadRoute(Shipment $shipment, int $leg)
    {
        $this->ensureShipmentAccess($shipment);

        $route = DB::table('shipment_legs as legs')
            ->join('locations as origin', 'origin.id', '=', 'legs.origin_location_id')
            ->join('locations as destination', 'destination.id', '=', 'legs.destination_location_id')
            ->where('legs.shipment_id', $shipment->id)
            ->where('legs.id', $leg)
            ->select(
                'legs.transport_mode',
                'origin.latitude as origin_latitude',
                'origin.longitude as origin_longitude',
                'destination.latitude as destination_latitude',
                'destination.longitude as destination_longitude'
            )
            ->first();

        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Tahapan perjalanan tidak ditemukan.',
            ], 404);
        }

        if ($route->transport_mode !== 'land') {
            return response()->json([
                'success' => false,
                'message' => 'Rute ini bukan transportasi darat.',
            ], 422);
        }

        $coordinates = [
            $route->origin_longitude,
            $route->origin_latitude,
            $route->destination_longitude,
            $route->destination_latitude,
        ];

        if (in_array(null, $coordinates, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Koordinat lokasi belum lengkap.',
            ], 422);
        }

        try {
            $baseUrl = rtrim(
                config(
                    'services.osrm.base_url',
                    'https://router.project-osrm.org'
                ),
                '/'
            );

            $response = Http::acceptJson()
                ->timeout(15)
                ->get(
                    $baseUrl . '/route/v1/driving/'
                    . $route->origin_longitude . ','
                    . $route->origin_latitude . ';'
                    . $route->destination_longitude . ','
                    . $route->destination_latitude,
                    [
                        'overview' => 'full',
                        'geometries' => 'geojson',
                    ]
                );

            if (!$response->successful()) {
                throw new \RuntimeException('OSRM request failed.');
            }

            $geometry = $response->json('routes.0.geometry.coordinates');

            if (!$geometry) {
                throw new \RuntimeException('Road route not found.');
            }

            return response()->json([
                'success' => true,
                'coordinates' => $geometry,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Layanan rute jalan sedang tidak tersedia.',
            ], 502);
        }
    }
}
