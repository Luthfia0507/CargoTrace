<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaService
{
    public function calculate(Shipment $shipment): array
    {
        $shipment->loadMissing('legs');

        $latestLeg = $shipment->legs
            ->sortByDesc('sequence')
            ->first();

        $expectedArrival = $latestLeg?->scheduled_arrival_at;
        $estimatedArrival = $shipment->estimated_delivery_at;

        if (!$expectedArrival || !$estimatedArrival) {
            return [
                'is_delayed' => false,
                'delay_minutes' => null,
                'delay_hours' => null,
                'severity' => null,
                'expected_arrival' => $expectedArrival,
                'estimated_arrival' => $estimatedArrival,
                'message' => 'Data jadwal atau estimasi tiba belum lengkap.',
            ];
        }

        $expected = Carbon::parse($expectedArrival);
        $estimated = Carbon::parse($estimatedArrival);

        $delayMinutes = max(
            0,
            $expected->diffInMinutes($estimated, false)
        );

        $delayHours = $delayMinutes / 60;

        $severity = null;

        if ($delayMinutes > 0 && $delayHours <= 6) {
            $severity = 'LOW';
        } elseif ($delayHours > 6 && $delayHours <= 24) {
            $severity = 'MEDIUM';
        } elseif ($delayHours > 24) {
            $severity = 'HIGH';
        }

        return [
            'is_delayed' => $delayMinutes > 0,
            'delay_minutes' => $delayMinutes,
            'delay_hours' => round($delayHours, 2),
            'severity' => $severity,
            'expected_arrival' => $expected->toDateTimeString(),
            'estimated_arrival' => $estimated->toDateTimeString(),
            'message' => $delayMinutes > 0
                ? 'Shipment diperkirakan mengalami keterlambatan.'
                : 'Shipment tidak menunjukkan keterlambatan berdasarkan jadwal ini.',
        ];
    }
}
