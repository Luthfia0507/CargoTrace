<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    private const CUSTOMER_VERIFICATION_SECONDS = 1800;

    /**
     * Mengambil shipment Customer yang sudah diverifikasi
     * dan masa verifikasinya belum habis.
     */
    private function verifiedCustomerShipmentIds(Request $request): array
    {
        // Session disimpan sebagai array bertingkat.
        $verifiedShipments = $request->session()->get(
            'customer_shipment_access',
            []
        );

        if (!is_array($verifiedShipments)) {
            return [];
        }

        $validShipmentIds = [];

        foreach ($verifiedShipments as $shipmentId => $verifiedAt) {
            $age = is_numeric($verifiedAt)
                ? now()->timestamp - (int) $verifiedAt
                : -1;

            if (
                $age >= 0 &&
                $age <= self::CUSTOMER_VERIFICATION_SECONDS
            ) {
                $validShipmentIds[] = (int) $shipmentId;
            } else {
                $request->session()->forget(
                    'customer_shipment_access.' . $shipmentId
                );
            }
        }

        return array_values(array_unique($validShipmentIds));
    }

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
            $shipmentIds = $this->verifiedCustomerShipmentIds($request);

            if (empty($shipmentIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('shipment_id', $shipmentIds);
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
