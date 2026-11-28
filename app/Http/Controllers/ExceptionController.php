<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ExceptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = DB::table('shipment_exceptions as e')
            ->join('shipments as s', 's.id', '=', 'e.shipment_id');

        if ($user->role?->name === 'customer') {
            $customer = $user->customer;

            if ($customer) {
                $query->where(function ($q) use ($customer) {
                    $q->where('s.sender_id', $customer->id)
                        ->orWhere('s.recipient_id', $customer->id);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $totalExceptions = (clone $query)->count();

        $openExceptions = (clone $query)
            ->where('e.status', 'open')
            ->count();

        $investigatingExceptions = (clone $query)
            ->where('e.status', 'investigating')
            ->count();

        $resolvedExceptions = (clone $query)
            ->where('e.status', 'resolved')
            ->count();

        $exceptions = (clone $query)
            ->select([
                'e.id',
                'e.shipment_id',
                'e.type',
                'e.severity',
                'e.status',
                'e.description',
                'e.created_at',
                'e.resolved_at',
                's.tracking_number',
            ])
            ->orderByDesc('e.created_at')
            ->paginate(10);

        return view('exceptions.index', compact(
            'exceptions',
            'totalExceptions',
            'openExceptions',
            'investigatingExceptions',
            'resolvedExceptions'
        ));
    }
}