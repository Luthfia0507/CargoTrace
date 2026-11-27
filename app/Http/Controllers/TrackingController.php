<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $trackingNumber = trim($request->input('tracking_number', ''));

        $shipment = null;
        $events = collect();
        $searched = $request->filled('tracking_number');

        if ($searched && $trackingNumber !== '') {
            $shipment = DB::table('shipments')
                ->where('tracking_number', $trackingNumber)
                ->first();

            if ($shipment) {
                $events = DB::table('shipment_events')
                    ->where('shipment_id', $shipment->id)
                    ->orderBy('event_time', 'asc')
                    ->orderBy('id', 'asc')
                    ->get();
            }
        }

        return view('tracking.index', compact(
            'trackingNumber',
            'shipment',
            'events',
            'searched'
        ));
    }
}
