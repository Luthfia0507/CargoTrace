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
        $notification = Notification::create([
            'user_id' => $recipient->id,
            'shipment_id' => $shipment?->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);

        // Jika penerima adalah customer, teruskan juga
        // informasi aktivitas kepada admin dan operator.
        if ($recipient->role?->name === 'customer' && $shipment) {
            $this->notifyStaffOnce(
                $shipment,
                $type,
                $title,
                $message,
                $data
            );
        }

        return $notification;
    }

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

        $customers = collect([
            $shipment->sender?->user,
            $shipment->recipient?->user,
        ])
            ->filter(fn ($user) =>
                $user && $user->role?->name === 'customer'
            )
            ->unique('id');

        foreach ($customers as $customer) {
            $this->send(
                $customer,
                $type,
                $title,
                $message,
                $shipment,
                $data
            );
        }

        return $customers->count();
    }

    public function sendToAdminsAndOperators(
        string $type,
        string $title,
        string $message,
        ?Shipment $shipment = null,
        array $data = []
    ): int {
        $staff = User::whereHas('role', function ($query) {
            $query->whereIn('name', ['admin', 'operator']);
        })->get();

        $count = 0;

        foreach ($staff as $user) {
            if ($this->notificationExists(
                $user,
                $shipment,
                $type,
                $title,
                $message
            )) {
                continue;
            }

            Notification::create([
                'user_id' => $user->id,
                'shipment_id' => $shipment?->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data,
            ]);

            $count++;
        }

        return $count;
    }

    private function notifyStaffOnce(
        Shipment $shipment,
        string $type,
        string $title,
        string $message,
        array $data = []
    ): void {
        $this->sendToAdminsAndOperators(
            $type,
            $title,
            $message,
            $shipment,
            $data
        );
    }

    private function notificationExists(
        User $user,
        ?Shipment $shipment,
        string $type,
        string $title,
        string $message
    ): bool {
        $query = Notification::where('user_id', $user->id)
            ->where('type', $type)
            ->where('title', $title)
            ->where('message', $message);

        if ($shipment) {
            $query->where('shipment_id', $shipment->id);
        } else {
            $query->whereNull('shipment_id');
        }

        return $query->exists();
    }
}
