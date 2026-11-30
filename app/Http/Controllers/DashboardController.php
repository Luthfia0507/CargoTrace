<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = strtolower($user->role?->name ?? '');

        if ($role === 'customer') {
            return redirect()->route('tracking.index');
        }

        abort_unless(in_array($role, ['admin', 'operator'], true), 403);

        $baseQuery = Shipment::query();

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
                        $subQuery->whereNotIn('status', ['DELIVERED', 'CANCELLED'])
                            ->whereNotNull('estimated_delivery_at')
                            ->where('estimated_delivery_at', '<', now());
                    });
            })
            ->count();

        $shipmentIds = (clone $baseQuery)->select('id');

        $openExceptions = ShipmentException::whereIn(
            'shipment_id',
            $shipmentIds
        )
            ->where('status', 'open')
            ->count();

        $latestExceptions = ShipmentException::with('shipment')
            ->where('status', 'open')
            ->whereIn('shipment_id', (clone $baseQuery)->select('id'))
            ->latest()
            ->take(4)
            ->get();

        $recentShipments = (clone $baseQuery)
            ->with([
                'sender',
                'recipient',
                'carrier',
                'origin',
                'destination',
            ])
            ->latest()
            ->take(6)
            ->get();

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
            ->filter(function ($shipment) {
                return count($shipment['points']) > 0;
            })
            ->values();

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

        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);
        $endDate = Carbon::now();

        $monthlyData = (clone $baseQuery)
            ->whereBetween('created_at', [$startMonth, $endDate])
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total')
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->get()
            ->keyBy(function ($item) {
                return sprintf('%04d-%02d', $item->year, $item->month);
            });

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
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'delayedShipments',
            'openExceptions',
            'recentShipments',
            'latestExceptions',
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
