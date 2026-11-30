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

        // Query dasar shipment.
        $baseQuery = Shipment::with([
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
                $baseQuery->where(function ($query) use ($customerId) {
                    $query->where('sender_id', $customerId)
                        ->orWhere('recipient_id', $customerId);
                });
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        }

        /*
         * Hitung statistik dari seluruh shipment
         * yang dapat diakses pengguna, bukan hanya halaman pagination.
         */
        $allShipments = (clone $baseQuery)->get();

        $statistics = [
            'total' => $allShipments->count(),
            'delayed' => 0,
            'on_time' => 0,
            'unavailable' => 0,
        ];

        foreach ($allShipments as $shipment) {
            $analysis = $etaService->calculate($shipment);

            if (!$analysis['available']) {
                $statistics['unavailable']++;
            } elseif ($analysis['is_delayed']) {
                $statistics['delayed']++;
            } else {
                $statistics['on_time']++;
            }
        }

        // Query terpisah untuk tabel dan filter.
        $query = clone $baseQuery;

        // Pencarian nomor tracking.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(
                'tracking_number',
                'like',
                "%{$search}%"
            );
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

        // Tambahkan hasil analisis ETA pada setiap shipment.
        $shipments->getCollection()->transform(
            function ($shipment) use ($etaService) {
                $shipment->eta_analysis = $etaService->calculate($shipment);

                return $shipment;
            }
        );

        return view('eta-delay.index', compact(
            'shipments',
            'statistics'
        ));
    }
}
