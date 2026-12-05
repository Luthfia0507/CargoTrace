<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;

class NotificationService
{
    public function send(
        User $recipient,
        string $type,
        string $title,
        string $message,
        ?Shipment $shipment = null,
        array $data = []
    ): Notification {
        return Notification::create([
            'user_id' => $recipient->id,
            'shipment_id' => $shipment?->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Mengirim notifikasi kepada akun customer pengirim
     * dan penerima shipment.
     */
    public function sendToShipmentCustomers(
        Shipment $shipment,
        string $type,
        string $title,
        string $message,
        array $data = []
    ): int {
        $shipment->loadMissing([
            'sender.user.role',
            'recipient.user.role',
        ]);

        $users = collect([
            $shipment->sender?->user,
            $shipment->recipient?->user,
        ])
            ->filter()
            ->filter(function (User $user) {
                return strtolower($user->role?->name ?? '') === 'customer';
            })
            ->unique('id');

        foreach ($users as $user) {
            $this->send(
                $user,
                $type,
                $title,
                $message,
                $shipment,
                $data
            );
        }

        return $users->count();
    }
}
