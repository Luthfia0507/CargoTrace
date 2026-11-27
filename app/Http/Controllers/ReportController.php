<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'status' => [
                'nullable',
                'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELAYED,DELIVERED,CANCELLED'
            ],
        ]);

        $statusOptions = [
            'CREATED' => 'Dibuat',
            'BOOKED' => 'Dipesan',
            'PICKED_UP' => 'Telah Dijemput',
            'IN_TRANSIT' => 'Dalam Perjalanan',
            'DELAYED' => 'Terlambat',
            'DELIVERED' => 'Terkirim',
            'CANCELLED' => 'Dibatalkan',
        ];

        $query = Shipment::with([
            'sender',
            'recipient',
            'carrier',
            'origin',
            'destination',
            'exceptions',
        ]);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shipments = (clone $query)
            ->latest('created_at')
            ->get();

        $totalShipments = $shipments->count();

        $statusCounts = $shipments
            ->groupBy(fn ($shipment) => strtoupper($shipment->status))
            ->map(fn ($items) => $items->count());

        return view('reports.index', [
            'shipments' => $shipments,
            'totalShipments' => $totalShipments,
            'statusCounts' => $statusCounts,
            'statusOptions' => $statusOptions,
            'dateFrom' => $request->input('date_from'),
            'dateTo' => $request->input('date_to'),
            'selectedStatus' => $request->input('status'),
        ]);
    }
}
