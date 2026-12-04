<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShipmentEditController extends Controller
{
    public function edit(Shipment $shipment)
    {
        abort_unless(
            in_array(
                strtolower(auth()->user()->role?->name ?? ''),
                ['admin', 'operator'],
                true
            ),
            403
        );

        $shipment->load('items');

        $customers = DB::table('customers')
            ->orderBy('name')
            ->get();

        $carriers = DB::table('carriers')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $locations = DB::table('locations')
            ->orderBy('name')
            ->get();

        return view('shipments.edit', compact(
            'shipment',
            'customers',
            'carriers',
            'locations'
        ));
    }

    public function update(Request $request, Shipment $shipment)
    {
        abort_unless(
            in_array(
                strtolower(auth()->user()->role?->name ?? ''),
                ['admin', 'operator'],
                true
            ),
            403
        );

        $data = $request->validate([
            'sender_id' => ['required', 'exists:customers,id'],
            'recipient_id' => [
                'required',
                'different:sender_id',
                'exists:customers,id',
            ],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],
            'transport_mode' => [
                'required',
                Rule::in(['land', 'sea', 'air']),
            ],
            'estimated_delivery_at' => [
                'nullable',
                'date',
            ],
            'declared_value' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'currency' => [
                'required',
                'string',
                'size:3',
            ],
            'package_description' => [
                'nullable',
                'string',
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => [
                'nullable',
                'integer',
                'distinct',
                'exists:shipment_items,id',
            ],
            'items.*.item_name' => [
                'required',
                'string',
                'max:255',
            ],
            'items.*.cargo_type' => [
                'nullable',
                'string',
                'max:255',
            ],
            'items.*.description' => [
                'nullable',
                'string',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.weight' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'items.*.volume' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);

        $trackingNumber = $shipment->tracking_number;

        DB::transaction(function () use (
            $shipment,
            $data,
            $request
        ) {
            $lockedShipment = Shipment::whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldShipmentValues = $lockedShipment->only([
                'sender_id',
                'recipient_id',
                'carrier_id',
                'origin_location_id',
                'destination_location_id',
                'transport_mode',
                'package_description',
                'weight',
                'declared_value',
                'currency',
                'estimated_delivery_at',
            ]);

            $oldItems = $lockedShipment->items()
                ->get()
                ->map(fn ($item) => $item->only([
                    'id',
                    'item_name',
                    'cargo_type',
                    'description',
                    'quantity',
                    'weight',
                    'volume',
                ]))
                ->values()
                ->all();

            $totalWeight = collect($data['items'])->sum(
                fn ($item) =>
                    (float) ($item['weight'] ?? 0)
                    * (int) $item['quantity']
            );

            $itemDescriptions = collect($data['items'])
                ->map(
                    fn ($item) =>
                        $item['item_name']
                        . ' (Qty: ' . $item['quantity'] . ')'
                )
                ->implode(', ');

            $lockedShipment->update([
                'sender_id' => $data['sender_id'],
                'recipient_id' => $data['recipient_id'],
                'carrier_id' => $data['carrier_id'] ?? null,
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'transport_mode' => $data['transport_mode'],
                'package_description' => $data['package_description']
                    ?? $itemDescriptions,
                'weight' => $totalWeight,
                'declared_value' => $data['declared_value'] ?? null,
                'currency' => strtoupper($data['currency']),
                'estimated_delivery_at' =>
                    $data['estimated_delivery_at'] ?? null,
            ]);

            $submittedIds = [];

            foreach ($data['items'] as $item) {
                $itemData = [
                    'item_name' => $item['item_name'],
                    'cargo_type' => $item['cargo_type'] ?? null,
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'weight' => $item['weight'] ?? null,
                    'volume' => $item['volume'] ?? null,
                ];

                if (!empty($item['id'])) {
                    $existingItem = $lockedShipment->items()
                        ->whereKey($item['id'])
                        ->firstOrFail();

                    $existingItem->update($itemData);
                    $submittedIds[] = $existingItem->id;
                } else {
                    $newItem = $lockedShipment->items()
                        ->create($itemData);

                    $submittedIds[] = $newItem->id;
                }
            }

            // Hanya item milik shipment ini yang tidak dikirim
            // kembali akan dihapus.
            $lockedShipment->items()
                ->whereNotIn('id', $submittedIds)
                ->delete();

            $newShipmentValues = $lockedShipment->fresh()->only([
                'sender_id',
                'recipient_id',
                'carrier_id',
                'origin_location_id',
                'destination_location_id',
                'transport_mode',
                'package_description',
                'weight',
                'declared_value',
                'currency',
                'estimated_delivery_at',
            ]);

            $newItems = $lockedShipment->items()
                ->get()
                ->map(fn ($item) => $item->only([
                    'id',
                    'item_name',
                    'cargo_type',
                    'description',
                    'quantity',
                    'weight',
                    'volume',
                ]))
                ->values()
                ->all();

            AuditLog::create([
                'actor_id' => $request->user()->id,
                'action' => 'shipment.updated',
                'entity_type' => Shipment::class,
                'entity_id' => $lockedShipment->id,
                'old_values' => [
                    'shipment' => $oldShipmentValues,
                    'items' => $oldItems,
                ],
                'new_values' => [
                    'shipment' => $newShipmentValues,
                    'items' => $newItems,
                ],
                'ip_address' => $request->ip(),
                'user_agent' => substr(
                    (string) $request->userAgent(),
                    0,
                    1000
                ),
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('shipments.show', $shipment)
            ->with(
                'success',
                "Data shipment {$trackingNumber} berhasil diperbarui. Riwayat tracking dan perjalanan tetap dipertahankan."
            );
    }
}
