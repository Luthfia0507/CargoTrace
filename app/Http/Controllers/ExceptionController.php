<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ExceptionController extends Controller
{
    public function index()
    {
        $exceptions = DB::table('shipment_exceptions as e')
            ->join('shipments as s', 'e.shipment_id', '=', 's.id')
            ->select(
                'e.id',
                'e.shipment_id',
                'e.type',
                'e.severity',
                'e.status',
                'e.description',
                'e.created_at',
                's.tracking_number'
            )
            ->orderByDesc('e.created_at')
            ->paginate(10);

        $totalExceptions = DB::table('shipment_exceptions')->count();

        $openExceptions = DB::table('shipment_exceptions')
            ->where('status', 'open')
            ->count();

        $resolvedExceptions = DB::table('shipment_exceptions')
            ->where('status', 'resolved')
            ->count();

        return view('exceptions.index', compact(
            'exceptions',
            'totalExceptions',
            'openExceptions',
            'resolvedExceptions'
        ));
    }
}
