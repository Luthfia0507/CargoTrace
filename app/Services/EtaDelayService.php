<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaDelayService
{
    public function calculate(Shipment $shipment): array
    {
        $shipment->loadMissing('legs');

        $lastLeg = $shipment->legs->sortBy('sequence')->last();

        $expectedArrival = $lastLeg?->scheduled_arrival_at
            ? Carbon::parse($lastLeg->scheduled_arrival_at)
            : null;

        $estimatedArrival = $shipment->estimated_delivery_at
            ? Carbon::parse($shipment->estimated_delivery_at)
            : null;

        $actualArrival = $shipment->delivered_at
            ? Carbon::parse($shipment->delivered_at)
            : null;

        $isDelivered = $actualArrival !== null
            || strtoupper($shipment->status) === 'DELIVERED';

        $comparisonTime = $isDelivered
            ? $actualArrival
            : $estimatedArrival;

        if (!$expectedArrival || !$comparisonTime) {
            return [
                'available' => false,
                'is_delayed' => false,
                'severity' => null,
                'delay_minutes' => 0,
                'delay_hours' => 0,
                'expected_arrival' => $expectedArrival,
                'estimated_arrival' => $estimatedArrival,
                'actual_arrival' => $actualArrival,
                'comparison_time' => $comparisonTime,
                'basis' => null,
                'message' => 'Data jadwal atau estimasi tiba belum lengkap.',
            ];
        }

        $differenceMinutes = max(
            0,
            (int) floor(
                ($comparisonTime->getTimestamp() - $expectedArrival->getTimestamp()) / 60
            )
        );

        $delayHours = $differenceMinutes / 60;

        $isDelayed = $differenceMinutes > 0;

        $severity = null;

        if ($isDelayed) {
            $lowThreshold = config('cargotrace.delay_thresholds.low_max_hours', 6);
            $mediumThreshold = config('cargotrace.delay_thresholds.medium_max_hours', 24);

            if ($delayHours <= $lowThreshold) {
                $severity = 'LOW';
            } elseif ($delayHours <= $mediumThreshold) {
                $severity = 'MEDIUM';
            } else {
                $severity = 'HIGH';
            }
        }

        return [
            'available' => true,
            'is_delayed' => $isDelayed,
            'severity' => $severity,
            'delay_minutes' => $differenceMinutes,
            'delay_hours' => round($delayHours, 2),
            'expected_arrival' => $expectedArrival,
            'estimated_arrival' => $estimatedArrival,
            'actual_arrival' => $actualArrival,
            'comparison_time' => $comparisonTime,
            'basis' => $isDelivered ? 'actual' : 'estimated',
            'message' => $isDelayed
                ? 'Pengiriman diperkirakan atau tercatat terlambat.'
                : 'Pengiriman sesuai jadwal.',
        ];
    }
}