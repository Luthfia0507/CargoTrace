<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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
            ->where('e.status', 'open')->count();

        $investigatingExceptions = (clone $query)
            ->where('e.status', 'investigating')->count();

        $resolvedExceptions = (clone $query)
            ->where('e.status', 'resolved')->count();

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

    public function show($id)
    {
        $exception = DB::table('shipment_exceptions as e')
            ->join('shipments as s', 's.id', '=', 'e.shipment_id')
            ->where('e.id', $id)
            ->select(
                'e.*',
                's.tracking_number'
            )
            ->first();

        abort_unless($exception, 404);

        return view('exceptions.show', compact('exception'));
    }

    public function edit($id)
    {
        $exception = DB::table('shipment_exceptions as e')
            ->join('shipments as s', 's.id', '=', 'e.shipment_id')
            ->where('e.id', $id)
            ->select(
                'e.*',
                's.tracking_number'
            )
            ->first();

        abort_unless($exception, 404);

        return view('exceptions.edit', compact('exception'));
    }

    public function update(Request $request, $id)
    {
        $exception = DB::table('shipment_exceptions')
            ->where('id', $id)
            ->first();

        abort_unless($exception, 404);

        $data = $request->validate([
            'type' => [
                'required',
                Rule::in([
                    'customs_hold',
                    'weather_delay',
                    'port_congestion',
                    'damaged',
                    'misrouted',
                    'documentation_issue',
                ]),
            ],
            'severity' => [
                'required',
                Rule::in(['low', 'medium', 'high', 'critical']),
            ],
            'status' => [
                'required',
                Rule::in(['open', 'investigating', 'resolved']),
            ],
            'description' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        $data['resolved_at'] = $data['status'] === 'resolved'
            ? ($exception->resolved_at ?? now())
            : null;

        $data['updated_at'] = now();

        DB::table('shipment_exceptions')
            ->where('id', $id)
            ->update($data);

        return redirect()
            ->route('exceptions.show', $id)
            ->with('success', 'Data exception berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $exception = DB::table('shipment_exceptions')
            ->where('id', $id)
            ->first();

        abort_unless($exception, 404);

        DB::table('shipment_exceptions')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('exceptions.index')
            ->with('success', 'Exception berhasil dihapus.');
    }
}
