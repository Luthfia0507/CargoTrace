<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Console\Command;

class BackfillStaffNotifications extends Command
{
    protected $signature = 'notifications:backfill-staff';

    protected $description = 'Create initial monitoring notifications for admin and operator';

    public function handle(): int
    {
        $staff = User::whereHas('role', function ($query) {
            $query->whereIn('name', ['admin', 'operator']);
        })->get();

        $shipments = Shipment::all();

        if ($staff->isEmpty()) {
            $this->warn('Tidak ditemukan akun admin atau operator.');
            return self::SUCCESS;
        }

        $created = 0;

        foreach ($staff as $user) {
            foreach ($shipments as $shipment) {
                $trackingNumber = $shipment->tracking_number
                    ?: 'Shipment #' . $shipment->id;

                $exists = Notification::where('user_id', $user->id)
                    ->where('shipment_id', $shipment->id)
                    ->where('type', 'shipment_monitoring')
                    ->exists();

                if ($exists) {
                    continue;
                }

                Notification::create([
                    'user_id' => $user->id,
                    'shipment_id' => $shipment->id,
                    'type' => 'shipment_monitoring',
                    'title' => 'Shipment dalam Pemantauan',
                    'message' => "Shipment {$trackingNumber} saat ini memiliki status {$shipment->status}. Silakan pantau proses pengirimannya.",
                    'data' => [
                        'tracking_number' => $shipment->tracking_number,
                        'status' => $shipment->status,
                    ],
                ]);

                $created++;
            }
        }

        $this->info("Berhasil membuat {$created} notifikasi pemantauan.");
        return self::SUCCESS;
    }
}
