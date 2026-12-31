<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'price_per_passenger',
        'is_active',
    ];

    // w specific database columns should be automatically converted when read or saved
    // When a user opens the app, React fetches those from your Laravel backend.
    // Before Laravel converts $example to JSON, it automatically runs the casts() method.
    // formats 15 into "15.00 for example, and 'boolean' turns 1 into true
    // Without that method for ex. Laravel would send 15 and 1,
    // React frontend would display $15 instead of $15.00, and any strict boolean check (trip.is_active === true) in your JavaScript or PHP tests would silently fail because 1 is a number, not true.
    protected function casts(): array
    {
        return [
            'price_per_passenger' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }
}