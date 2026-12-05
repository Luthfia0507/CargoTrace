<?php

namespace App\Observers;

use App\Models\Shipment;
use App\Services\NotificationService;

class ShipmentObserver
{
    public function created(Shipment $shipment): void
    {
        $trackingNumber = $shipment->tracking_number
            ?: 'Shipment #' . $shipment->id;

        app(NotificationService::class)
            ->sendToAdminsAndOperators(
                'shipment_created',
                'Shipment Baru Dibuat',
                "Shipment {$trackingNumber} telah dibuat dan menunggu proses operasional.",
                $shipment,
                [
                    'tracking_number' => $shipment->tracking_number,
                    'status' => $shipment->status,
                ]
            );
    }
}
