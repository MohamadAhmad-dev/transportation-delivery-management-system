<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'license_number',
        'license_expiry_date',
        'status',
    ];

    // // Define a method that tells Laravel how to automatically convert specific database columns
    protected function casts(): array
    {
        // // Return a list (array) of column names and the data types they should become
        return [
            // / Automatically convert the 'license_expiry_date' column from plain text into a smart date object
            'license_expiry_date' => 'date',
        ];
    }
    
    // means each driver profile belongs to one user account.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vehicle(): HasOne
    {
        return $this->hasOne(Vehicle::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(Delivery::class);
    }
}