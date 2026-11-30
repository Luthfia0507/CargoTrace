<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;

class EtaDelayService
{
    public function calculate(Shipment $shipment): array
    {
        $shipment->loadMissing('legs');

        // Ambil jadwal kedatangan dari leg terakhir.
        $lastLeg = $shipment->legs
            ->sortBy('sequence')
            ->last();

        $legExpectedArrival = $lastLeg?->scheduled_arrival_at
            ? Carbon::parse($lastLeg->scheduled_arrival_at)
            : null;

        // Ambil ETA dari data shipment.
        $estimatedArrival = $shipment->estimated_delivery_at
            ? Carbon::parse($shipment->estimated_delivery_at)
            : null;

        // Ambil waktu kedatangan aktual.
        $actualArrival = $shipment->delivered_at
            ? Carbon::parse($shipment->delivered_at)
            : null;

        $status = strtoupper((string) $shipment->status);

        $isDelivered = $status === 'DELIVERED';

        /*
         * Gunakan jadwal leg terakhir sebagai prioritas.
         * Jika kosong, gunakan estimated_delivery_at.
         */
        $expectedArrival = $legExpectedArrival ?? $estimatedArrival;

        /*
         * Shipment Delivered dibandingkan dengan waktu aktual.
         * Shipment yang belum Delivered dibandingkan dengan
         * waktu ETA atau waktu sekarang jika ETA sudah terlewati.
         */
        if ($isDelivered) {
            $comparisonTime = $actualArrival;
            $basis = 'actual';
        } else {
            $now = Carbon::now();

            if ($estimatedArrival) {
                if ($estimatedArrival->greaterThan($now)) {
                    $comparisonTime = $estimatedArrival->copy();
                    $basis = 'estimated';
                } else {
                    $comparisonTime = $now->copy();
                    $basis = 'current';
                }
            } else {
                $comparisonTime = $now->copy();
                $basis = 'current';
            }
        }

        // Periksa kelengkapan data.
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
                'basis' => $basis,
                'message' => 'Data jadwal atau waktu kedatangan belum lengkap.',
            ];
        }

        // Hitung keterlambatan dalam menit.
        $differenceMinutes = max(
            0,
            (int) floor(
                (
                    $comparisonTime->getTimestamp()
                    - $expectedArrival->getTimestamp()
                ) / 60
            )
        );

        $delayHours = $differenceMinutes / 60;

        $isDelayed = $differenceMinutes > 0;

        // Tentukan severity berdasarkan konfigurasi.
        $severity = null;

        if ($isDelayed) {
            $lowThreshold = (float) config(
                'cargotrace.delay_thresholds.low_max_hours',
                6
            );

            $mediumThreshold = (float) config(
                'cargotrace.delay_thresholds.medium_max_hours',
                24
            );

            if ($delayHours <= $lowThreshold) {
                $severity = 'LOW';
            } elseif ($delayHours <= $mediumThreshold) {
                $severity = 'MEDIUM';
            } else {
                $severity = 'HIGH';
            }
        }

        // Pesan hasil monitoring.
        if ($isDelivered) {
            $message = $isDelayed
                ? 'Pengiriman tiba lebih lambat dari jadwal.'
                : 'Pengiriman tiba sesuai jadwal.';
        } elseif ($isDelayed) {
            $message = 'Pengiriman belum tiba dan telah melewati jadwal kedatangan.';
        } elseif ($basis === 'estimated') {
            $message = 'Estimasi kedatangan masih sesuai jadwal.';
        } else {
            $message = 'Pengiriman belum melewati jadwal kedatangan.';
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
            'basis' => $basis,
            'message' => $message,
        ];
    }
}
