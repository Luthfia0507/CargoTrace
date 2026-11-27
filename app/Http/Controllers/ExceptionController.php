<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ExceptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Query dasar exception beserta data shipment
        $query = DB::table('shipment_exceptions as e')
            ->join('shipments as s', 'e.shipment_id', '=', 's.id');

        // Customer hanya dapat melihat exception
        // dari shipment miliknya sendiri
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

        // Daftar exception
        $exceptions = (clone $query)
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

        // Statistik mengikuti hak akses pengguna
        $totalExceptions = (clone $query)
            ->count('e.id');

        $openExceptions = (clone $query)
            ->where('e.status', 'open')
            ->count('e.id');

        $resolvedExceptions = (clone $query)
            ->where('e.status', 'resolved')
            ->count('e.id');

        return view('exceptions.index', compact(
            'exceptions',
            'totalExceptions',
            'openExceptions',
            'resolvedExceptions'
        ));
    }
}
