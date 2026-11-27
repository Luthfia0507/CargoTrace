<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'address',
        'country',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shipmentsSent(): HasMany
    {
        return $this->hasMany(Shipment::class, 'sender_id');
    }

    public function shipmentsReceived(): HasMany
    {
        return $this->hasMany(Shipment::class, 'recipient_id');
    }
}
