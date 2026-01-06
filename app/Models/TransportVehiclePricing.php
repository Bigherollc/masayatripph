<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportVehiclePricing extends Model
{
    use HasFactory;

    protected $table = 'transport_vehicle_pricing';

    protected $fillable = [
        'vehicle_id',
        'price_per_km',
        'price_per_km_points',
        'base_fare',
        'base_fare_points',
        'half_day_rate',
        'half_day_rate_points',
        'full_day_rate',
        'full_day_rate_points',
        'half_day_hours',
        'full_day_hours',
        'currency',
    ];

    protected $casts = [
        'price_per_km' => 'decimal:2',
        'base_fare' => 'decimal:2',
        'base_fare_points' => 'decimal:2',
        'half_day_rate' => 'decimal:2',
        'half_day_rate_points' => 'decimal:2',
        'full_day_rate' => 'decimal:2',
        'full_day_rate_points' => 'decimal:2',
    ];

    /**
     * Get the vehicle this pricing belongs to
     */
    public function vehicle()
    {
        return $this->belongsTo(TransportVehicle::class, 'vehicle_id');
    }

    /**
     * Calculate price for pickup & drop service
     */
    public function calculatePickupDropPrice(float $distanceKm): float
    {
        $distanceFare = $distanceKm * $this->price_per_km;
        return max($this->base_fare, $distanceFare);
    }

    /**
     * Calculate points for pickup & drop service
     */
    public function calculatePickupDropPoints(float $distanceKm): float
    {
        // Currently no per-km points, so just base fare points
        // If eventually we add price_per_km_points, we add it here
        return $this->base_fare_points;
    }

    /**
     * Calculate price for car hire service
     */
    public function calculateCarHirePrice(string $durationType, int $durationValue): float
    {
        switch ($durationType) {
            case 'half_day':
                return $this->half_day_rate * $durationValue;
            case 'daily':
                return $this->full_day_rate * $durationValue;
            default:
                return 0;
        }
    }

    /**
     * Calculate points for car hire service
     */
    public function calculateCarHirePoints(string $durationType, int $durationValue): float
    {
        switch ($durationType) {
            case 'half_day':
                return $this->half_day_rate_points * $durationValue;
            case 'daily':
                return $this->full_day_rate_points * $durationValue;
            default:
                return 0;
        }
    }

    /**
     * Get the best rate for given hours (auto-select half-day vs daily)
     */
    public function getBestRateForHours(int $hours): array
    {
        $halfDays = ceil($hours / $this->half_day_hours);
        $halfDayTotal = $this->half_day_rate * $halfDays;
        $days = ceil($hours / $this->full_day_hours);
        $dailyTotal = $this->full_day_rate * $days;

        $options = [
            ['type' => 'half_day', 'value' => $halfDays, 'total' => $halfDayTotal],
            ['type' => 'daily', 'value' => $days, 'total' => $dailyTotal],
        ];

        usort($options, fn($a, $b) => $a['total'] <=> $b['total']);

        return $options[0];
    }
}
