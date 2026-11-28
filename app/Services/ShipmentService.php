<?php

namespace App\Services;

use App\Models\Shipment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function create(array $data): Shipment
    {
        $this->validateLocations($data);

        return DB::transaction(function () use ($data) {
            if (empty($data['status'])) {
                $data['status'] = 'CREATED';
            }

            $shipment = new Shipment();
            $shipment->fill($data);
            $shipment->save();

            return $shipment->fresh([
                'sender',
                'recipient',
                'carrier',
                'origin',
                'destination',
            ]);
        });
    }

    public function update(Shipment $shipment, array $data): Shipment
    {
        return DB::transaction(function () use ($shipment, $data) {
            $shipment = Shipment::query()
                ->lockForUpdate()
                ->findOrFail($shipment->id);

            // Status hanya boleh diubah melalui TrackingService.
            unset($data['status']);

            $mergedData = array_merge(
                $shipment->only([
                    'origin_location_id',
                    'destination_location_id',
                ]),
                $data
            );

            $this->validateLocations($mergedData);

            $shipment->fill($data);
            $shipment->save();

            return $shipment->fresh([
                'sender',
                'recipient',
                'carrier',
                'origin',
                'destination',
            ]);
        });
    }

    public function delete(Shipment $shipment): bool
    {
        return DB::transaction(function () use ($shipment) {
            $shipment = Shipment::query()
                ->lockForUpdate()
                ->findOrFail($shipment->id);

            return (bool) $shipment->delete();
        });
    }

    private function validateLocations(array $data): void
    {
        $origin = $data['origin_location_id'] ?? null;
        $destination = $data['destination_location_id'] ?? null;

        if (
            $origin !== null &&
            $destination !== null &&
            (string) $origin === (string) $destination
        ) {
            throw ValidationException::withMessages([
                'destination_location_id' =>
                    'Lokasi asal dan tujuan tidak boleh sama.',
            ]);
        }
    }
}
