<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class JourneyScheduleService
{
    private const SPEEDS = [
        'land' => 45,
        'sea' => 25,
        'air' => 700,
    ];

    private const DISTANCE_FACTORS = [
        'land' => 1.25,
        'sea' => 1.15,
        'air' => 1.00,
    ];

    private const TRANSIT_BUFFER_HOURS = 4;

    public function recalculate(int $shipmentId): void
    {
        $legs = DB::table('shipment_legs')
            ->where('shipment_id', $shipmentId)
            ->orderBy('sequence')
            ->get();

        $previousArrival = null;

        foreach ($legs as $index => $leg) {
            $departure = $index === 0
                ? $leg->scheduled_departure_at
                : ($previousArrival
                    ? Carbon::parse($previousArrival)
                        ->addHours(self::TRANSIT_BUFFER_HOURS)
                    : null);

            $arrival = null;

            if ($departure) {
                $locations = DB::table('locations')
                    ->whereIn('id', [
                        $leg->origin_location_id,
                        $leg->destination_location_id,
                    ])
                    ->get()
                    ->keyBy('id');

                $origin = $locations->get($leg->origin_location_id);
                $destination = $locations->get($leg->destination_location_id);

                if (
                    $origin &&
                    $destination &&
                    $origin->latitude !== null &&
                    $origin->longitude !== null &&
                    $destination->latitude !== null &&
                    $destination->longitude !== null
                ) {
                    $distance = $this->distance(
                        (float) $origin->latitude,
                        (float) $origin->longitude,
                        (float) $destination->latitude,
                        (float) $destination->longitude
                    );

                    $mode = strtolower($leg->transport_mode);
                    $speed = self::SPEEDS[$mode] ?? null;
                    $factor = self::DISTANCE_FACTORS[$mode] ?? 1;

                    if ($speed) {
                        $hours = max(
                            1,
                            ($distance * $factor) / $speed
                        );

                        $arrival = Carbon::parse($departure)
                            ->addMinutes((int) ceil($hours * 60));
                    }
                }
            }

            DB::table('shipment_legs')
                ->where('id', $leg->id)
                ->update([
                    'scheduled_departure_at' => $departure,
                    'scheduled_arrival_at' => $arrival,
                    'updated_at' => now(),
                ]);

            $previousArrival = $arrival;
        }
    }

    private function distance(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $earthRadius = 6371;

        $latDifference = deg2rad($lat2 - $lat1);
        $lonDifference = deg2rad($lon2 - $lon1);

        $a = sin($latDifference / 2) ** 2
            + cos(deg2rad($lat1))
            * cos(deg2rad($lat2))
            * sin($lonDifference / 2) ** 2;

        return $earthRadius * 2 * atan2(
            sqrt($a),
            sqrt(1 - $a)
        );
    }
}