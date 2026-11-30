<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const CUSTOMER_ACCESS_MINUTES = 30;

    public function index()
    {
        $user = auth()->user();
        $role = strtolower($user->role?->name ?? '');

        abort_unless(
            in_array($role, ['admin', 'operator', 'customer'], true),
            403
        );

        $isCustomer = $role === 'customer';
        $isOperator = $role === 'operator';

        /*
        |--------------------------------------------------------------------------
        | DATA CUSTOMER YANG SUDAH DIVERIFIKASI
        |--------------------------------------------------------------------------
        */

        if ($isCustomer) {
            $access = session('customer_shipment_access', []);

            if (!is_array($access)) {
                $access = [];
            }

            $validAccess = [];
            $currentTimestamp = now()->timestamp;

            foreach ($access as $shipmentId => $verifiedAt) {
                $verifiedAt = (int) $verifiedAt;

                $isValid = $verifiedAt > 0
                    && $verifiedAt <= $currentTimestamp
                    && ($currentTimestamp - $verifiedAt)
                        <= self::CUSTOMER_ACCESS_MINUTES * 60;

                if ($isValid) {
                    $validAccess[(int) $shipmentId] = $verifiedAt;
                }
            }

            if (empty($validAccess)) {
                session()->forget('customer_shipment_access');
            } else {
                session()->put('customer_shipment_access', $validAccess);
            }

            $verifiedIds = array_keys($validAccess);

            $baseQuery = Shipment::query()
                ->whereIn('id', $verifiedIds);
        } else {
            $baseQuery = Shipment::query();
        }

        /*
        |--------------------------------------------------------------------------
        | STATISTIK UTAMA
        |--------------------------------------------------------------------------
        */

        $totalShipments = (clone $baseQuery)->count();

        $inTransitShipments = (clone $baseQuery)
            ->whereIn('status', ['IN_TRANSIT', 'PICKED_UP'])
            ->count();

        $deliveredShipments = (clone $baseQuery)
            ->where('status', 'DELIVERED')
            ->count();

        $delayedShipments = (clone $baseQuery)
            ->where(function ($query) {
                $query->where('status', 'DELAYED')
                    ->orWhere(function ($subQuery) {
                        $subQuery
                            ->whereNotIn('status', ['DELIVERED', 'CANCELLED'])
                            ->whereNotNull('estimated_delivery_at')
                            ->where('estimated_delivery_at', '<', now());
                    });
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | KETEPATAN WAKTU PENGIRIMAN
        |--------------------------------------------------------------------------
        */

        $deliveredWithSchedule = (clone $baseQuery)
            ->where('status', 'DELIVERED')
            ->whereNotNull('delivered_at')
            ->whereNotNull('estimated_delivery_at');

        $onTimeEligible = (clone $deliveredWithSchedule)->count();

        $onTimeDeliveries = (clone $deliveredWithSchedule)
            ->whereColumn('delivered_at', '<=', 'estimated_delivery_at')
            ->count();

        $onTimeDeliveryRate = $onTimeEligible > 0
            ? round(($onTimeDeliveries / $onTimeEligible) * 100, 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | EXCEPTION
        |--------------------------------------------------------------------------
        */

        $shipmentIds = (clone $baseQuery)->select('id');

        $openExceptions = ShipmentException::whereIn(
            'shipment_id',
            $shipmentIds
        )
            ->whereIn('status', ['open', 'investigating'])
            ->count();

        $latestExceptions = ShipmentException::with('shipment')
            ->whereIn('status', ['open', 'investigating'])
            ->whereIn(
                'shipment_id',
                (clone $baseQuery)->select('id')
            )
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | SHIPMENT TERBARU
        |--------------------------------------------------------------------------
        */

        $recentShipments = (clone $baseQuery)
            ->with([
                'sender',
                'recipient',
                'carrier',
                'origin',
                'destination',
            ])
            ->latest()
            ->take(8)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | PERFORMA CARRIER
        |--------------------------------------------------------------------------
        */

        $carrierShipments = (clone $baseQuery)
            ->with('carrier')
            ->whereNotNull('carrier_id')
            ->get(['id', 'carrier_id', 'status']);

        $carrierPerformance = $carrierShipments
            ->groupBy('carrier_id')
            ->map(function ($items) {
                $carrier = $items->first()->carrier;

                return [
                    'name' => $carrier?->name ?? 'Carrier tidak diketahui',
                    'total' => $items->count(),
                    'delivered' => $items->where('status', 'DELIVERED')->count(),
                    'in_transit' => $items->whereIn(
                        'status',
                        ['IN_TRANSIT', 'PICKED_UP']
                    )->count(),
                ];
            })
            ->sortByDesc('total')
            ->take(5)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | DATA PETA
        |--------------------------------------------------------------------------
        */

        $mapShipments = (clone $baseQuery)
            ->with([
                'origin',
                'destination',
                'legs.origin',
                'legs.destination',
            ])
            ->latest()
            ->take(100)
            ->get()
            ->map(function ($shipment) {
                $routePoints = [];

                if ($shipment->origin) {
                    $routePoints[] = $shipment->origin;
                }

                foreach ($shipment->legs as $leg) {
                    if ($leg->origin) {
                        $routePoints[] = $leg->origin;
                    }

                    if ($leg->destination) {
                        $routePoints[] = $leg->destination;
                    }
                }

                if ($shipment->destination) {
                    $routePoints[] = $shipment->destination;
                }

                $points = [];

                foreach ($routePoints as $location) {
                    if (
                        $location->latitude === null ||
                        $location->longitude === null ||
                        !is_numeric($location->latitude) ||
                        !is_numeric($location->longitude)
                    ) {
                        continue;
                    }

                    $point = [
                        'name' => $location->name,
                        'city' => $location->city,
                        'latitude' => (float) $location->latitude,
                        'longitude' => (float) $location->longitude,
                    ];

                    $lastPoint = end($points);

                    if (
                        !$lastPoint ||
                        $lastPoint['latitude'] !== $point['latitude'] ||
                        $lastPoint['longitude'] !== $point['longitude']
                    ) {
                        $points[] = $point;
                    }
                }

                return [
                    'id' => $shipment->id,
                    'tracking_number' => $shipment->tracking_number,
                    'status' => $shipment->status,
                    'points' => $points,
                ];
            })
            ->filter(fn ($shipment) => count($shipment['points']) > 0)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | GRAFIK STATUS
        |--------------------------------------------------------------------------
        */

        $statusLabels = [
            'PENDING' => 'Menunggu',
            'CREATED' => 'Dibuat',
            'BOOKED' => 'Dipesan',
            'PICKED_UP' => 'Diambil',
            'IN_TRANSIT' => 'Dalam Perjalanan',
            'DELIVERED' => 'Terkirim',
            'DELAYED' => 'Terlambat',
            'CANCELLED' => 'Dibatalkan',
            'EXCEPTION' => 'Bermasalah',
        ];

        $statusData = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        $chartStatusLabels = [];
        $chartStatusValues = [];
        $chartStatusKeys = [];

        foreach ($statusData as $item) {
            $status = strtoupper($item->status ?? 'PENDING');

            $chartStatusKeys[] = $status;

            $chartStatusLabels[] = $statusLabels[$status]
                ?? ucwords(strtolower(str_replace('_', ' ', $status)));

            $chartStatusValues[] = (int) $item->total;
        }

        /*
        |--------------------------------------------------------------------------
        | GRAFIK TREN ENAM BULAN
        |--------------------------------------------------------------------------
        */

        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);
        $endDate = Carbon::now();

        $monthlyData = (clone $baseQuery)
            ->whereBetween('created_at', [$startMonth, $endDate])
            ->selectRaw(
                'YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total'
            )
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->get()
            ->keyBy(fn ($item) => sprintf(
                '%04d-%02d',
                $item->year,
                $item->month
            ));

        $monthlyLabels = [];
        $monthlyValues = [];
        $monthlyKeys = [];

        for ($i = 0; $i < 6; $i++) {
            $month = $startMonth->copy()->addMonths($i);
            $key = $month->format('Y-m');

            $monthlyKeys[] = $key;
            $monthlyLabels[] = $month->translatedFormat('M Y');
            $monthlyValues[] = (int) ($monthlyData[$key]->total ?? 0);
        }

        return view('dashboard', compact(
            'role',
            'isCustomer',
            'isOperator',
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'delayedShipments',
            'onTimeDeliveryRate',
            'onTimeEligible',
            'onTimeDeliveries',
            'openExceptions',
            'recentShipments',
            'latestExceptions',
            'carrierPerformance',
            'mapShipments',
            'chartStatusLabels',
            'chartStatusValues',
            'chartStatusKeys',
            'monthlyLabels',
            'monthlyValues',
            'monthlyKeys'
        ));
    }
}
