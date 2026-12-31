<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = [
        'customer_id',
        'driver_id',
        'service_type',
        'pickup_address',
        'destination_id',
        'destination_address',
        'scheduled_at',
        'passenger_count',
        'price_per_passenger',
        'sender_name',
        'sender_phone',
        'receiver_name',
        'receiver_phone',
        'object_description',
        'total_price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'passenger_count' => 'integer',
            'price_per_passenger' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}