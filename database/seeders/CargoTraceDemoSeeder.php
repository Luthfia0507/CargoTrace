<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentLeg;
use App\Models\ShipmentEvent;
use App\Models\ShipmentException;

class CargoTraceDemoSeeder extends Seeder
{
    public function run(): void
    {
        // CUSTOMERS
        $sender = Customer::updateOrCreate(
            ['email' => 'export@acme.test'],
            [
                'name' => 'Acme Export Ltd',
                'company' => 'Acme Export Ltd',
                'phone' => '+65 6123 4567',
                'country' => 'Singapore',
            ]
        );

        $recipient = Customer::updateOrCreate(
            ['email' => 'contact@nordic.test'],
            [
                'name' => 'Nordic Retail GmbH',
                'company' => 'Nordic Retail GmbH',
                'phone' => '+49 3012 3456',
                'country' => 'Germany',
            ]
        );

        $australiaCustomer = Customer::updateOrCreate(
            ['email' => 'import@pacific.test'],
            [
                'name' => 'Pacific Imports Pty',
                'company' => 'Pacific Imports Pty',
                'phone' => '+61 2912 3456',
                'country' => 'Australia',
            ]
        );

        $canadaCustomer = Customer::updateOrCreate(
            ['email' => 'logistics@maple.test'],
            [
                'name' => 'Maple Distribution Inc',
                'company' => 'Maple Distribution Inc',
                'phone' => '+1 416 555 0100',
                'country' => 'Canada',
            ]
        );

        // CARRIERS
        $oceanCarrier = Carrier::updateOrCreate(
            ['code' => 'OBL'],
            [
                'name' => 'OceanBridge Logistics',
                'contact_email' => 'support@oceanbridge.test',
                'is_active' => true,
            ]
        );

        $airCarrier = Carrier::updateOrCreate(
            ['code' => 'SFC'],
            [
                'name' => 'SkyFreight Cargo',
                'contact_email' => 'support@skyfreight.test',
                'is_active' => true,
            ]
        );

        // LOCATIONS
        $singapore = Location::updateOrCreate(
            ['code' => 'SGSIN'],
            [
                'name' => 'Port of Singapore',
                'type' => 'port',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'latitude' => 1.2644,
                'longitude' => 103.8220,
            ]
        );

        $rotterdam = Location::updateOrCreate(
            ['code' => 'NLRTM'],
            [
                'name' => 'Port of Rotterdam',
                'type' => 'port',
                'city' => 'Rotterdam',
                'country' => 'Netherlands',
                'latitude' => 51.9244,
                'longitude' => 4.4777,
            ]
        );

        $sydney = Location::updateOrCreate(
            ['code' => 'AUSYD'],
            [
                'name' => 'Port of Sydney',
                'type' => 'port',
                'city' => 'Sydney',
                'country' => 'Australia',
                'latitude' => -33.8688,
                'longitude' => 151.2093,
            ]
        );

        $losAngeles = Location::updateOrCreate(
            ['code' => 'USLAX'],
            [
                'name' => 'Port of Los Angeles',
                'type' => 'port',
                'city' => 'Los Angeles',
                'country' => 'United States',
                'latitude' => 33.7405,
                'longitude' => -118.2720,
            ]
        );

        // SHIPMENT 1: IN TRANSIT
        $shipment1 = Shipment::updateOrCreate(
            ['tracking_number' => 'CT-2026-001'],
            [
                'sender_id' => $sender->id,
                'recipient_id' => $recipient->id,
                'carrier_id' => $oceanCarrier->id,
                'origin_location_id' => $singapore->id,
                'destination_location_id' => $rotterdam->id,
                'transport_mode' => 'sea',
                'status' => 'IN_TRANSIT',
                'package_description' => 'Electronic components',
                'weight' => 850,
                'declared_value' => 25000,
                'currency' => 'USD',
                'shipped_at' => now()->subDays(5),
                'estimated_delivery_at' => now()->addDays(8),
            ]
        );

        // SHIPMENT 2: DELIVERED
        $shipment2 = Shipment::updateOrCreate(
            ['tracking_number' => 'CT-2026-002'],
            [
                'sender_id' => $sender->id,
                'recipient_id' => $australiaCustomer->id,
                'carrier_id' => $oceanCarrier->id,
                'origin_location_id' => $singapore->id,
                'destination_location_id' => $sydney->id,
                'transport_mode' => 'sea',
                'status' => 'DELIVERED',
                'package_description' => 'Fashion and textile products',
                'weight' => 420,
                'declared_value' => 12000,
                'currency' => 'USD',
                'shipped_at' => now()->subDays(12),
                'estimated_delivery_at' => now()->subDays(2),
                'delivered_at' => now()->subDays(3),
            ]
        );

        // SHIPMENT 3: DELAYED
        $shipment3 = Shipment::updateOrCreate(
            ['tracking_number' => 'CT-2026-003'],
            [
                'sender_id' => $recipient->id,
                'recipient_id' => $canadaCustomer->id,
                'carrier_id' => $airCarrier->id,
                'origin_location_id' => $rotterdam->id,
                'destination_location_id' => $losAngeles->id,
                'transport_mode' => 'air',
                'status' => 'DELAYED',
                'package_description' => 'Industrial spare parts',
                'weight' => 120,
                'declared_value' => 18000,
                'currency' => 'USD',
                'shipped_at' => now()->subDays(7),
                'estimated_delivery_at' => now()->subHours(20),
            ]
        );

        // SHIPMENT 4: BOOKED
        $shipment4 = Shipment::updateOrCreate(
            ['tracking_number' => 'CT-2026-004'],
            [
                'sender_id' => $australiaCustomer->id,
                'recipient_id' => $recipient->id,
                'carrier_id' => $oceanCarrier->id,
                'origin_location_id' => $sydney->id,
                'destination_location_id' => $rotterdam->id,
                'transport_mode' => 'sea',
                'status' => 'BOOKED',
                'package_description' => 'Food packaging materials',
                'weight' => 650,
                'declared_value' => 9500,
                'currency' => 'USD',
                'shipped_at' => null,
                'estimated_delivery_at' => now()->addDays(18),
            ]
        );

        // SHIPMENT 5: IN TRANSIT
        $shipment5 = Shipment::updateOrCreate(
            ['tracking_number' => 'CT-2026-005'],
            [
                'sender_id' => $sender->id,
                'recipient_id' => $canadaCustomer->id,
                'carrier_id' => $airCarrier->id,
                'origin_location_id' => $singapore->id,
                'destination_location_id' => $losAngeles->id,
                'transport_mode' => 'air',
                'status' => 'IN_TRANSIT',
                'package_description' => 'Consumer electronics',
                'weight' => 210,
                'declared_value' => 32000,
                'currency' => 'USD',
                'shipped_at' => now()->subDays(2),
                'estimated_delivery_at' => now()->addDays(3),
            ]
        );

        // SHIPMENT LEGS
        $shipments = [
            [$shipment1, $singapore, $rotterdam, $oceanCarrier],
            [$shipment2, $singapore, $sydney, $oceanCarrier],
            [$shipment3, $rotterdam, $losAngeles, $airCarrier],
            [$shipment4, $sydney, $rotterdam, $oceanCarrier],
            [$shipment5, $singapore, $losAngeles, $airCarrier],
        ];

        foreach ($shipments as [$shipment, $origin, $destination, $carrier]) {
            ShipmentLeg::updateOrCreate(
                [
                    'shipment_id' => $shipment->id,
                    'sequence' => 1,
                ],
                [
                    'carrier_id' => $carrier->id,
                    'origin_location_id' => $origin->id,
                    'destination_location_id' => $destination->id,
                    'status' => $shipment->status,
                    'scheduled_departure_at' => $shipment->shipped_at,
                    'scheduled_arrival_at' => $shipment->estimated_delivery_at,
                ]
            );
        }

        // TRACKING EVENTS
        $event1 = ShipmentEvent::firstOrCreate(
            [
                'shipment_id' => $shipment1->id,
                'status' => 'IN_TRANSIT',
            ],
            [
                'location_id' => $singapore->id,
                'description' => 'Shipment departed from Singapore and is currently in transit.',
                'event_time' => now()->subDays(5),
            ]
        );

        $event2 = ShipmentEvent::firstOrCreate(
            [
                'shipment_id' => $shipment2->id,
                'status' => 'DELIVERED',
            ],
            [
                'location_id' => $sydney->id,
                'description' => 'Shipment successfully delivered to the destination.',
                'event_time' => now()->subDays(3),
            ]
        );

        $event3 = ShipmentEvent::firstOrCreate(
            [
                'shipment_id' => $shipment3->id,
                'status' => 'DELAYED',
            ],
            [
                'location_id' => $rotterdam->id,
                'description' => 'Shipment is delayed due to a customs inspection.',
                'event_time' => now()->subHours(20),
            ]
        );

        // OPEN EXCEPTION
        ShipmentException::updateOrCreate(
            [
                'shipment_id' => $shipment3->id,
                'type' => 'customs_hold',
            ],
            [
                'shipment_event_id' => $event3->id,
                'severity' => 'high',
                'status' => 'open',
                'description' => 'Shipment is being held for additional customs inspection.',
            ]
        );
    }
}

