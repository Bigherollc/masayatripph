<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransportVehicle extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transport_vehicles';

    protected $fillable = [
        'name',
        'vehicle_type',
        'brand',
        'model',
        'plate_number',
        'drivers_code',
        'passenger_capacity',
        'luggage_capacity',
        'description',
        'image',
        'parked_address',
        'parked_latitude',
        'parked_longitude',
        'service_radius_km',
        'available_for_pickup_drop',
        'available_for_car_hire',
        'is_active',
    ];

    protected $casts = [
        'parked_latitude' => 'decimal:8',
        'parked_longitude' => 'decimal:8',
        'available_for_pickup_drop' => 'boolean',
        'available_for_car_hire' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get the pricing for this vehicle
     */
    public function pricing()
    {
        return $this->hasOne(TransportVehiclePricing::class, 'vehicle_id');
    }

    /**
     * Get the images for this vehicle
     */
    public function images()
    {
        return $this->hasMany(TransportVehicleImage::class, 'vehicle_id');
    }

    /**
     * Get the primary image for this vehicle
     */
    public function primaryImage()
    {
        return $this->hasOne(TransportVehicleImage::class, 'vehicle_id')->where('is_primary', true);
    }

    /**
     * Get the bookings for this vehicle
     */
    public function bookings()
    {
        return $this->hasMany(TransportBooking::class, 'vehicle_id');
    }

    /**
     * Check if a location is within service area
     */
    public function isWithinServiceArea(float $latitude, float $longitude): bool
    {
        $distance = $this->calculateDistance($latitude, $longitude);
        return $distance <= $this->service_radius_km;
    }

    /**
     * Calculate distance from parked location to given coordinates (Haversine formula)
     * This is for initial check, actual road distance should be fetched from Google Maps
     */
    public function calculateDistance(float $latitude, float $longitude): float
    {
        $earthRadius = 6371; // Earth's radius in km

        $latDiff = deg2rad($latitude - $this->parked_latitude);
        $lonDiff = deg2rad($longitude - $this->parked_longitude);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
            cos(deg2rad($this->parked_latitude)) * cos(deg2rad($latitude)) *
            sin($lonDiff / 2) * sin($lonDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Check if vehicle is available for a given time range
     */
    public function isAvailable(string $date, string $startTime, ?string $endTime = null): bool
    {
        $query = $this->bookings()
            ->where('pickup_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress']);

        if ($endTime) {
            // Check for overlapping bookings
            $query->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('pickup_time', [$startTime, $endTime])
                    ->orWhere(function ($subQ) use ($startTime, $endTime) {
                        $subQ->where('pickup_time', '<=', $startTime)
                            ->whereNotNull('hire_end_time')
                            ->where('hire_end_time', '>=', $startTime);
                    });
            });
        } else {
            $query->where('pickup_time', $startTime);
        }

        return $query->count() === 0;
    }

    /**
     * Scope for active vehicles
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for vehicles available for pickup & drop
     */
    public function scopeForPickupDrop($query)
    {
        return $query->where('available_for_pickup_drop', true);
    }

    /**
     * Scope for vehicles available for car hire
     */
    public function scopeForCarHire($query)
    {
        return $query->where('available_for_car_hire', true);
    }
}
