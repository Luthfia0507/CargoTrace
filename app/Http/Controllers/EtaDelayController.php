<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\EtaDelayService;
use Illuminate\Http\Request;

class EtaDelayController extends Controller
{
    public function index(Request $request, EtaDelayService $etaService)
    {
        $user = $request->user();

        $query = Shipment::with([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
            'legs',
        ]);

        // Customer hanya dapat melihat shipment miliknya.
        if ($user->role?->name === 'customer') {
            $customerId = $user->customer?->id;

            if ($customerId) {
                $query->where(function ($q) use ($customerId) {
                    $q->where('sender_id', $customerId)
                        ->orWhere('recipient_id', $customerId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Pencarian nomor tracking.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('tracking_number', 'like', "%{$search}%");
        }

        // Filter status shipment.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter carrier.
        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->carrier_id);
        }

        $shipments = $query
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $shipments->getCollection()->transform(function ($shipment) use ($etaService) {
            $shipment->eta_analysis = $etaService->calculate($shipment);

            return $shipment;
        });

        $statistics = [
            'total' => Shipment::when(
                $user->role?->name === 'customer',
                function ($q) use ($user) {
                    $customerId = $user->customer?->id;

                    if (!$customerId) {
                        return $q->whereRaw('1 = 0');
                    }

                    return $q->where(function ($subQuery) use ($customerId) {
                        $subQuery->where('sender_id', $customerId)
                            ->orWhere('recipient_id', $customerId);
                    });
                }
            )->count(),

            'delayed' => $shipments->getCollection()
                ->filter(fn ($shipment) => $shipment->eta_analysis['is_delayed'])
                ->count(),

            'on_time' => $shipments->getCollection()
                ->filter(fn ($shipment) => $shipment->eta_analysis['available']
                    && !$shipment->eta_analysis['is_delayed'])
                ->count(),

            'unavailable' => $shipments->getCollection()
                ->filter(fn ($shipment) => !$shipment->eta_analysis['available'])
                ->count(),
        ];

        return view('eta-delay.index', compact(
            'shipments',
            'statistics'
        ));
    }
}