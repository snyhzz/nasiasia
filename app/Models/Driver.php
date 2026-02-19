<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'license_number',
        'vehicle_type',
        'vehicle_brand',
        'vehicle_number',
        'vehicle_color',
        'status',
        'rating',
        'total_deliveries',
        'current_latitude',
        'current_longitude',
        'last_location_update',
        'is_verified',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'decimal:1',
            'current_latitude' => 'decimal:8',
            'current_longitude' => 'decimal:8',
            'last_location_update' => 'datetime',
            'is_verified' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function locations()
    {
        return $this->hasMany(DriverLocation::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Order::class, 'driver_id', 'user_id');
    }

    /**
     * Scopes
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('is_active', true);
    }

    public function scopeBusy($query)
    {
        return $query->where('status', 'busy');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
}
