<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExceptionService
{
    private const TYPES = [
        'CUSTOMS_HOLD',
        'WEATHER_DELAY',
        'PORT_CONGESTION',
        'DAMAGED',
        'MISROUTED',
        'DOCUMENTATION_ISSUE',
    ];

    private const SEVERITIES = [
        'low',
        'medium',
        'high',
        'critical',
    ];

    private const STATUSES = [
        'open',
        'investigating',
        'resolved',
    ];

    public function create(
        Shipment $shipment,
        array $data,
        User $actor
    ): ShipmentException {
        $type = strtoupper($data['type'] ?? '');
        $severity = strtolower($data['severity'] ?? 'medium');

        if (!in_array($type, self::TYPES, true)) {
            throw ValidationException::withMessages([
                'type' => 'Jenis exception tidak valid.',
            ]);
        }

        if (!in_array($severity, self::SEVERITIES, true)) {
            throw ValidationException::withMessages([
                'severity' => 'Severity exception tidak valid.',
            ]);
        }

        if (empty($data['description'])) {
            throw ValidationException::withMessages([
                'description' => 'Deskripsi exception wajib diisi.',
            ]);
        }

        return DB::transaction(function () use (
            $shipment,
            $data,
            $actor,
            $type,
            $severity
        ) {
            $event = ShipmentEvent::create([
                'shipment_id' => $shipment->id,
                'shipment_leg_id' => null,
                'location_id' => null,
                'updated_by' => $actor->id,
                'status' => $shipment->status,
                'description' => 'Shipment exception reported: '
                    . $data['description'],
                'event_time' => now(),
            ]);

            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'shipment_event_id' => $event->id,
                'type' => $type,
                'severity' => $severity,
                'status' => 'open',
                'description' => $data['description'],
                'resolved_by' => null,
                'resolved_at' => null,
            ]);

            app(AuditLogService::class)->record(
                $actor,
                'shipment_exception.created',
                $exception,
                null,
                [
                    'shipment_id' => $shipment->id,
                    'type' => $type,
                    'severity' => $severity,
                    'status' => 'open',
                    'description' => $data['description'],
                ],
            );

            $this->notifyCustomers(
                $shipment,
                $exception,
                'shipment_exception_created',
                'Exception Pengiriman Baru',
                "Terdapat kendala pada pengiriman {$shipment->tracking_number}: {$type}."
            );

            return $exception->fresh();
        });
    }

    public function update(
        ShipmentException $exception,
        array $data,
        User $actor
    ): ShipmentException {
        return DB::transaction(function () use (
            $exception,
            $data,
            $actor
        ) {
            $exception = ShipmentException::query()
                ->lockForUpdate()
                ->findOrFail($exception->id);

            $oldValues = [
                'type' => $exception->type,
                'severity' => $exception->severity,
                'status' => $exception->status,
                'description' => $exception->description,
            ];

            if (isset($data['type'])) {
                $type = strtoupper($data['type']);

                if (!in_array($type, self::TYPES, true)) {
                    throw ValidationException::withMessages([
                        'type' => 'Jenis exception tidak valid.',
                    ]);
                }

                $exception->type = $type;
            }

            if (isset($data['severity'])) {
                $severity = strtolower($data['severity']);

                if (!in_array($severity, self::SEVERITIES, true)) {
                    throw ValidationException::withMessages([
                        'severity' => 'Severity exception tidak valid.',
                    ]);
                }

                $exception->severity = $severity;
            }

            if (isset($data['description'])) {
                $exception->description = $data['description'];
            }

            if (isset($data['status'])) {
                $status = strtolower($data['status']);

                if (!in_array($status, self::STATUSES, true)) {
                    throw ValidationException::withMessages([
                        'status' => 'Status exception tidak valid.',
                    ]);
                }

                $exception->status = $status;

                if ($status === 'resolved') {
                    $exception->resolved_by = $actor->id;
                    $exception->resolved_at = now();
                } else {
                    $exception->resolved_by = null;
                    $exception->resolved_at = null;
                }
            }

            $exception->save();

            $newValues = [
                'type' => $exception->type,
                'severity' => $exception->severity,
                'status' => $exception->status,
                'description' => $exception->description,
            ];

            if ($oldValues !== $newValues) {
                app(AuditLogService::class)->record(
                    $actor,
                    'shipment_exception.updated',
                    $exception,
                    $oldValues,
                    $newValues,
                );

                if ($oldValues['status'] !== $newValues['status']) {
                    $shipment = $exception->shipment;

                    if ($shipment) {
                        ShipmentEvent::create([
                            'shipment_id' => $shipment->id,
                            'shipment_leg_id' => null,
                            'location_id' => null,
                            'updated_by' => $actor->id,
                            'status' => $shipment->status,
                            'description' => 'Shipment exception status changed to '
                                . strtoupper($newValues['status'])
                                . ': ' . $exception->description,
                            'event_time' => now(),
                        ]);

                        $resolved = $newValues['status'] === 'resolved';

                        $this->notifyCustomers(
                            $shipment,
                            $exception,
                            'shipment_exception_status',
                            $resolved
                                ? 'Exception Pengiriman Diselesaikan'
                                : 'Status Exception Diperbarui',
                            $resolved
                                ? "Kendala pada pengiriman {$shipment->tracking_number} telah diselesaikan."
                                : "Status kendala pengiriman {$shipment->tracking_number} berubah menjadi {$newValues['status']}."
                        );
                    }
                }
            }

            return $exception->fresh();
        });
    }

    private function notifyCustomers(
        Shipment $shipment,
        ShipmentException $exception,
        string $notificationType,
        string $title,
        string $message
    ): void {
        $shipment->loadMissing(['sender.user', 'recipient.user']);

        $users = collect([
            $shipment->sender?->user,
            $shipment->recipient?->user,
        ])->filter()->unique('id');

        foreach ($users as $user) {
            app(NotificationService::class)->send(
                $user,
                $notificationType,
                $title,
                $message,
                $shipment,
                [
                    'exception_id' => $exception->id,
                    'exception_type' => $exception->type,
                    'severity' => $exception->severity,
                    'status' => $exception->status,
                ]
            );
        }
    }
}
