<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const CUSTOMER_VERIFICATION_MINUTES = 30;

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
        $isAdmin = $role === 'admin';

        /*
        |--------------------------------------------------------------------------
        | BATASI DATA CUSTOMER BERDASARKAN RESI TERVERIFIKASI
        |--------------------------------------------------------------------------
        */

        $verifiedIds = [];

        if ($isCustomer) {
            $access = session('customer_shipment_access', []);
            $validAccess = [];
            $currentTimestamp = now()->timestamp;

            foreach ((array) $access as $shipmentId => $verifiedAt) {
                $verifiedAt = (int) $verifiedAt;

                $isValid = $verifiedAt > 0
                    && $verifiedAt <= $currentTimestamp
                    && ($currentTimestamp - $verifiedAt)
                        <= self::CUSTOMER_VERIFICATION_MINUTES * 60;

                if ($isValid) {
                    $validAccess[(int) $shipmentId] = $verifiedAt;
                }
            }

            if ($validAccess) {
                session()->put('customer_shipment_access', $validAccess);
                $verifiedIds = array_keys($validAccess);
            } else {
                session()->forget('customer_shipment_access');
            }
        }

        /*
        |--------------------------------------------------------------------------
        | QUERY UTAMA
        |--------------------------------------------------------------------------
        */

        $baseQuery = Shipment::query();

        if ($isCustomer) {
            $baseQuery->whereIn('id', $verifiedIds);
        }

        $shipments = (clone $baseQuery)
            ->with([
                'sender',
                'recipient',
                'carrier',
                'origin',
                'destination',
                'legs.origin',
                'legs.destination',
            ])
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGIRIMAN
        |--------------------------------------------------------------------------
        */

        $totalShipments = $shipments->count();

        $inTransitShipments = $shipments
            ->whereIn('status', ['IN_TRANSIT', 'PICKED_UP'])
            ->count();

        $deliveredShipments = $shipments
            ->where('status', 'DELIVERED')
            ->count();

        $delayedShipments = $shipments->filter(function ($shipment) {
            $status = strtoupper($shipment->status ?? '');

            if ($status === 'DELAYED') {
                return true;
            }

            return !in_array(
                $status,
                ['DELIVERED', 'CANCELLED'],
                true
            )
                && $shipment->estimated_delivery_at
                && Carbon::parse($shipment->estimated_delivery_at)->isPast();
        })->count();

        /*
        |--------------------------------------------------------------------------
        | KETEPATAN WAKTU PENGIRIMAN
        |--------------------------------------------------------------------------
        */

        $onTimeEligibleShipments = $shipments->filter(function ($shipment) {
            return strtoupper($shipment->status ?? '') === 'DELIVERED'
                && !empty($shipment->delivered_at)
                && !empty($shipment->estimated_delivery_at);
        });

        $onTimeEligible = $onTimeEligibleShipments->count();

        $onTimeDeliveries = $onTimeEligibleShipments
            ->filter(function ($shipment) {
                return Carbon::parse($shipment->delivered_at)
                    ->lessThanOrEqualTo(
                        Carbon::parse($shipment->estimated_delivery_at)
                    );
            })
            ->count();

        $onTimeDeliveryRate = $onTimeEligible > 0
            ? ($onTimeDeliveries / $onTimeEligible) * 100
            : 0;

        /*
        |--------------------------------------------------------------------------
        | DATA GRAFIK STATUS
        |--------------------------------------------------------------------------
        */

        $statusDefinitions = [
            'CREATED' => 'Dibuat',
            'BOOKED' => 'Dipesan',
            'PICKED_UP' => 'Diambil',
            'IN_TRANSIT' => 'Dalam Perjalanan',
            'DELAYED' => 'Terlambat',
            'DELIVERED' => 'Terkirim',
            'CANCELLED' => 'Dibatalkan',
        ];

        $chartStatusKeys = array_keys($statusDefinitions);
        $chartStatusLabels = array_values($statusDefinitions);

        $chartStatusValues = [];

        foreach ($chartStatusKeys as $status) {
            $chartStatusValues[] = $shipments
                ->where('status', $status)
                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | TREN PENGIRIMAN ENAM BULAN
        |--------------------------------------------------------------------------
        */

        $monthlyLabels = [];
        $monthlyValues = [];
        $monthlyKeys = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $monthKey = $month->format('Y-m');

            $monthlyKeys[] = $monthKey;
            $monthlyLabels[] = $month->format('M Y');

            $monthlyValues[] = $shipments
                ->filter(function ($shipment) use ($monthKey) {
                    return $shipment->created_at
                        && Carbon::parse($shipment->created_at)
                            ->format('Y-m') === $monthKey;
                })
                ->count();
        }

        /*
        |--------------------------------------------------------------------------
        | DATA PETA PENGIRIMAN
        |--------------------------------------------------------------------------
        */

        $mapShipments = $shipments
            ->map(function ($shipment) {
                $locations = collect();

                if ($shipment->origin) {
                    $locations->push($shipment->origin);
                }

                foreach ($shipment->legs as $leg) {
                    if ($leg->origin) {
                        $locations->push($leg->origin);
                    }

                    if ($leg->destination) {
                        $locations->push($leg->destination);
                    }
                }

                if ($shipment->destination) {
                    $locations->push($shipment->destination);
                }

                $points = $locations
                    ->filter(function ($location) {
                        return is_numeric($location->latitude ?? null)
                            && is_numeric($location->longitude ?? null)
                            && $location->latitude !== null
                            && $location->longitude !== null;
                    })
                    ->unique(function ($location) {
                        return $location->id
                            ?? ($location->latitude . ',' . $location->longitude);
                    })
                    ->values()
                    ->map(function ($location) {
                        return [
                            'name' => $location->name ?? 'Lokasi',
                            'city' => $location->city ?? '',
                            'latitude' => (float) $location->latitude,
                            'longitude' => (float) $location->longitude,
                        ];
                    })
                    ->values()
                    ->all();

                return [
                    'id' => $shipment->id,
                    'tracking_number' => $shipment->tracking_number,
                    'points' => $points,
                ];
            })
            ->filter(function ($shipment) {
                return count($shipment['points']) > 0;
            })
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | SHIPMENT TERBARU
        |--------------------------------------------------------------------------
        */

        $recentShipments = $isCustomer
            ? $shipments
            : $shipments->take(6);

        /*
        |--------------------------------------------------------------------------
        | PERFORMA CARRIER
        |--------------------------------------------------------------------------
        */

        $carrierPerformance = [];

        if (!$isCustomer) {
            $carrierPerformance = $shipments
                ->filter(function ($shipment) {
                    return $shipment->carrier !== null;
                })
                ->groupBy(function ($shipment) {
                    return $shipment->carrier_id;
                })
                ->map(function ($group) {
                    $carrier = $group->first()->carrier;

                    return [
                        'name' => $carrier->name ?? 'Unknown Carrier',
                        'total' => $group->count(),
                        'delivered' => $group
                            ->where('status', 'DELIVERED')
                            ->count(),
                        'in_transit' => $group
                            ->whereIn('status', ['IN_TRANSIT', 'PICKED_UP'])
                            ->count(),
                    ];
                })
                ->sortByDesc('total')
                ->values()
                ->all();
        }

        /*
        |--------------------------------------------------------------------------
        | EXCEPTION
        |--------------------------------------------------------------------------
        */

        $openExceptions = 0;
        $latestExceptions = collect();

        if (!$isCustomer && $shipments->isNotEmpty()) {
            $shipmentIds = $shipments->pluck('id')->all();

            $exceptionQuery = ShipmentException::with('shipment')
                ->whereIn('shipment_id', $shipmentIds);

            $openExceptions = (clone $exceptionQuery)
                ->whereIn('status', ['open', 'investigating'])
                ->count();

            $latestExceptions = $exceptionQuery
                ->whereIn('status', ['open', 'investigating'])
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', compact(
            'isCustomer',
            'isOperator',
            'isAdmin',
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'delayedShipments',
            'onTimeDeliveryRate',
            'onTimeDeliveries',
            'onTimeEligible',
            'chartStatusLabels',
            'chartStatusValues',
            'chartStatusKeys',
            'monthlyLabels',
            'monthlyValues',
            'monthlyKeys',
            'mapShipments',
            'recentShipments',
            'carrierPerformance',
            'openExceptions',
            'latestExceptions'
        ));
    }
}
