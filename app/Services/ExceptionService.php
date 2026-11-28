<?php

namespace App\Services;

use App\Models\Shipment;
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
    ];

    private const STATUSES = [
        'open',
        'investigating',
        'resolved',
    ];

    public function create(
        Shipment $shipment,
        array $data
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
            $type,
            $severity
        ) {
            $exception = new ShipmentException();

            $exception->forceFill([
                'shipment_id' => $shipment->id,
                'shipment_event_id' => $data['shipment_event_id'] ?? null,
                'type' => $type,
                'severity' => $severity,
                'status' => 'open',
                'description' => $data['description'],
                'resolved_by' => null,
                'resolved_at' => null,
            ]);

            $exception->save();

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

            return $exception->fresh();
        });
    }
}
