<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    private const TRANSITIONS = [
        'CREATED' => ['BOOKED', 'CANCELLED'],
        'BOOKED' => ['PICKED_UP', 'CANCELLED'],
        'PICKED_UP' => ['IN_TRANSIT', 'DELAYED'],
        'IN_TRANSIT' => ['DELAYED', 'DELIVERED'],
        'DELAYED' => ['IN_TRANSIT', 'DELIVERED'],
        'DELIVERED' => [],
        'CANCELLED' => [],
    ];

    public function addEvent(
        Shipment $shipment,
        array $data,
        User $actor
    ): ShipmentEvent {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $shipment = Shipment::query()
                ->lockForUpdate()
                ->findOrFail($shipment->id);

            $newStatus = strtoupper($data['status'] ?? '');

            if (!array_key_exists($newStatus, self::TRANSITIONS)) {
                throw ValidationException::withMessages([
                    'status' => 'Status tracking tidak valid.',
                ]);
            }

            $originalStatus = strtoupper($shipment->status ?? 'CREATED');
            $currentStatus = $originalStatus;

            if ($currentStatus === 'PENDING') {
                $currentStatus = 'CREATED';
            }

            $sameStatus = $newStatus === $currentStatus;

            if (
                !$sameStatus &&
                !in_array(
                    $newStatus,
                    self::TRANSITIONS[$currentStatus] ?? [],
                    true
                )
            ) {
                throw ValidationException::withMessages([
                    'status' => "Transisi status dari {$currentStatus} ke {$newStatus} tidak diizinkan.",
                ]);
            }

            $eventTime = isset($data['event_time'])
                ? Carbon::parse($data['event_time'])
                : now();

            $latestEvent = ShipmentEvent::query()
                ->where('shipment_id', $shipment->id)
                ->orderByDesc('event_time')
                ->orderByDesc('id')
                ->first();

            if (
                $latestEvent &&
                $eventTime->lt(Carbon::parse($latestEvent->event_time))
            ) {
                throw ValidationException::withMessages([
                    'event_time' =>
                        'Waktu tracking tidak boleh lebih awal dari event sebelumnya.',
                ]);
            }

            if (!empty($data['shipment_leg_id'])) {
                $legExists = $shipment->legs()
                    ->whereKey($data['shipment_leg_id'])
                    ->exists();

                if (!$legExists) {
                    throw ValidationException::withMessages([
                        'shipment_leg_id' =>
                            'Shipment leg tidak ditemukan pada shipment ini.',
                    ]);
                }
            }

            $event = new ShipmentEvent();

            $event->forceFill([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => $data['shipment_leg_id'] ?? null,
                'location_id' => $data['location_id'] ?? null,
                'updated_by' => $actor->id,
                'status' => $newStatus,
                'description' => $data['description'] ?? null,
                'event_time' => $eventTime,
            ]);

            $event->save();

            $statusChanged = $originalStatus !== $newStatus;

            if ($statusChanged) {
                $shipment->status = $newStatus;
            }

            if ($newStatus === 'PICKED_UP' && !$shipment->shipped_at) {
                $shipment->shipped_at = $eventTime;
            }

            if ($newStatus === 'DELIVERED') {
                $shipment->delivered_at = $eventTime;
            }

            if ($statusChanged) {
                app(AuditLogService::class)->record(
                    $actor,
                    'shipment.status_changed',
                    $shipment,
                    ['status' => $originalStatus],
                    ['status' => $newStatus],
                );

                $this->notifyCustomers($shipment, $newStatus, $event);
            }

            $shipment->save();

            return $event->fresh(['shipment', 'location']);
        });
    }

    private function notifyCustomers(
        Shipment $shipment,
        string $status,
        ShipmentEvent $event
    ): void {
        $shipment->loadMissing(['sender.user', 'recipient.user']);

        $users = collect([
            $shipment->sender?->user,
            $shipment->recipient?->user,
        ])->filter()->unique('id');

        foreach ($users as $user) {
            app(NotificationService::class)->send(
                $user,
                'shipment_status',
                'Status Pengiriman Diperbarui',
                "Pengiriman {$shipment->tracking_number} sekarang berstatus {$status}.",
                $shipment,
                [
                    'status' => $status,
                    'event_id' => $event->id,
                    'event_time' => $event->event_time?->toISOString(),
                ]
            );
        }
    }

    public function getTimeline(Shipment $shipment)
    {
        return ShipmentEvent::query()
            ->where('shipment_id', $shipment->id)
            ->with('location')
            ->orderBy('event_time')
            ->orderBy('id')
            ->get();
    }
}
