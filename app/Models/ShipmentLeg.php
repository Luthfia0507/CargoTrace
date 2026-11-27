<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShipmentLeg extends Model
{
    protected $fillable = [
        'shipment_id',
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
        'sequence',
        'transport_mode',
        'status',
        'scheduled_departure_at',
        'actual_departure_at',
        'scheduled_arrival_at',
        'actual_arrival_at',
    ];

    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'scheduled_departure_at' => 'datetime',
            'actual_departure_at' => 'datetime',
            'scheduled_arrival_at' => 'datetime',
            'actual_arrival_at' => 'datetime',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class);
    }
}
