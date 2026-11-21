<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role?->name;

        $baseQuery = Shipment::query();

        // Customer hanya dapat melihat shipment miliknya.
        if ($role === 'customer') {
            $customer = $user->customer;

            if ($customer) {
                $baseQuery->where(function ($query) use ($customer) {
                    $query->where('sender_id', $customer->id)
                        ->orWhere('recipient_id', $customer->id);
                });
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        }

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
        )->where('status', 'open')->count();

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

        $latestExceptions = ShipmentException::with('shipment')
            ->where('status', 'open')
            ->whereIn('shipment_id', (clone $baseQuery)->select('id'))
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard', compact(
            'totalShipments',
            'inTransitShipments',
            'deliveredShipments',
            'delayedShipments',
            'openExceptions',
            'recentShipments',
            'latestExceptions'
        ));
    }
}
