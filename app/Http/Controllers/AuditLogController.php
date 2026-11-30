<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AuditLogController extends Controller
{
    public function index()
    {
        $logs = DB::table('audit_logs')
            ->leftJoin('users', 'audit_logs.actor_id', '=', 'users.id')
            ->select(
                'audit_logs.*',
                'users.name as actor_name'
            )
            ->orderByDesc('audit_logs.created_at')
            ->paginate(20);

        return view('audit-logs.index', compact('logs'));
    }
}
