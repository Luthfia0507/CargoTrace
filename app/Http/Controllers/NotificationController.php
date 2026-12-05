<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Query notifikasi sesuai hak akses pengguna.
     */
    private function notificationQuery(Request $request)
    {
        $user = $request->user();
        $role = strtolower($user->role?->name ?? '');

        abort_unless(
            in_array($role, ['admin', 'operator', 'customer'], true),
            403
        );

        $query = Notification::query()
            ->where('user_id', $user->id);

        if ($role === 'customer') {
            $customerId = DB::table('customers')
                ->where('user_id', $user->id)
                ->value('id');

            if (!$customerId) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereHas('shipment', function ($shipmentQuery) use ($customerId) {
                    $shipmentQuery->where(function ($q) use ($customerId) {
                        $q->where('sender_id', $customerId)
                            ->orWhere('recipient_id', $customerId);
                    });
                });
            }
        }

        return $query;
    }

    /**
     * Daftar notifikasi.
     */
    public function index(Request $request)
    {
        $notifications = $this->notificationQuery($request)
            ->with('shipment')
            ->latest()
            ->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    /**
     * Tandai satu notifikasi sudah dibaca.
     */
    public function markAsRead(
        Request $request,
        Notification $notification
    ) {
        $allowedNotification = $this->notificationQuery($request)
            ->whereKey($notification->id)
            ->firstOrFail();

        if (!$allowedNotification->read_at) {
            $allowedNotification->read_at = now();
            $allowedNotification->save();
        }

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    /**
     * Tandai semua notifikasi yang boleh diakses sudah dibaca.
     */
    public function markAllAsRead(Request $request)
    {
        $this->notificationQuery($request)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
