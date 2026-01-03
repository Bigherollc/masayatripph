<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class TransportBooking extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transport_bookings';

    protected $fillable = [
        'booking_number',
        'vehicle_id',
        'user_id',
        'service_type',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_country_code',
        'pickup_address',
        'pickup_latitude',
        'pickup_longitude',
        'dropoff_address',
        'dropoff_latitude',
        'dropoff_longitude',
        'pickup_date',
        'pickup_time',
        'schedule_now',
        'hire_duration_type',
        'hire_duration_value',
        'hire_end_time',
        'distance_km',
        'estimated_duration_minutes',
        'base_fare',
        'distance_fare',
        'duration_fare',
        'taxes_fees',
        'discount',
        'total_amount',
        'currency',
        'payment_method',
        'payment_status',
        'payment_reference',
        'payment_intent_id',
        'paid_at',
        'status',
        'special_request',
        'cancellation_reason',
        'cancelled_at',
        'otp',
    ];

    protected $casts = [
        'pickup_latitude' => 'decimal:8',
        'pickup_longitude' => 'decimal:8',
        'dropoff_latitude' => 'decimal:8',
        'dropoff_longitude' => 'decimal:8',
        'pickup_date' => 'date',
        'schedule_now' => 'boolean',
        'hire_end_time' => 'datetime',
        'distance_km' => 'decimal:2',
        'base_fare' => 'decimal:2',
        'distance_fare' => 'decimal:2',
        'duration_fare' => 'decimal:2',
        'taxes_fees' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Boot function for model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->booking_number)) {
                $model->booking_number = self::generateBookingNumber();
            }
        });
    }

    /**
     * Generate unique booking number
     */
    public static function generateBookingNumber(): string
    {
        $prefix = 'TRN';
        $year = date('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;
        return $prefix . '-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Get the vehicle for this booking
     */
    public function vehicle()
    {
        return $this->belongsTo(TransportVehicle::class, 'vehicle_id');
    }

    /**
     * Get the user for this booking
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Check if booking is for pickup & drop service
     */
    public function isPickupDrop(): bool
    {
        return $this->service_type === 'pickup_drop';
    }

    /**
     * Check if booking is for car hire service
     */
    public function isCarHire(): bool
    {
        return $this->service_type === 'car_hire';
    }

    /**
     * Check if booking is paid
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Check if booking can be cancelled
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    /**
     * Mark booking as paid
     */
    public function markAsPaid(string $paymentMethod, ?string $paymentReference = null): void
    {
        $this->update([
            'payment_status' => 'paid',
            'payment_method' => $paymentMethod,
            'payment_reference' => $paymentReference,
            'paid_at' => now(),
            'status' => 'confirmed',
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancel(?string $reason = null): void
    {
        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
        ]);
    }

    /**
     * Scope for pending bookings
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for confirmed bookings
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope for pickup & drop service
     */
    public function scopePickupDrop($query)
    {
        return $query->where('service_type', 'pickup_drop');
    }

    /**
     * Scope for car hire service
     */
    public function scopeCarHire($query)
    {
        return $query->where('service_type', 'car_hire');
    }

    /**
     * Get formatted pickup datetime
     */
    public function getPickupDatetimeAttribute(): string
    {
        return $this->pickup_date->format('M d, Y') . ' at ' . $this->pickup_time;
    }

    /**
     * Get duration display text
     */
    public function getDurationDisplayAttribute(): string
    {
        if ($this->isPickupDrop()) {
            return $this->estimated_duration_minutes . ' mins';
        }

        $value = $this->hire_duration_value;
        switch ($this->hire_duration_type) {
            case 'hourly':
                return $value . ' hour' . ($value > 1 ? 's' : '');
            case 'half_day':
                return $value . ' half-day' . ($value > 1 ? 's' : '');
            case 'daily':
                return $value . ' day' . ($value > 1 ? 's' : '');
            default:
                return '';
        }
    }
}
