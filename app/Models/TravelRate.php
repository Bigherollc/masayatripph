<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TravelRate extends Model
{
    protected $table = 'travel_rates';
    protected $fillable = [
        'travel_package_id',
        'availability',
        'date',
        'currency',
        'contract_price',
        'markup_percentage',
        'selling_price',
        'points',
    ];

    public function travelPackage()
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id', 'id');
    }


    public function isAvailableFor($pax)
    {
        return $this->availability >= $pax;
    }


    public function getFormattedPriceAttribute()
    {
        return $this->currency . ' ' . number_format($this->selling_price, 2);
    }


    public function getFormattedContractPriceAttribute()
    {
        return $this->currency . ' ' . number_format($this->contract_price, 2);
    }


    public function getIsTodayAttribute()
    {
        return $this->date->isToday();
    }


    public function getIsFutureAttribute()
    {
        return $this->date->isFuture();
    }


    public function getIsPastAttribute()
    {
        return $this->date->isPast();
    }


    public function getDaysUntilAttribute()
    {
        return now()->diffInDays($this->date, false);
    }


    public function getIsAvailableAttribute()
    {
        return $this->availability > 0;
    }

    public function getMarkupAmountAttribute()
    {
        if (!$this->contract_price || !$this->markup_percentage) {
            return 0;
        }
        return ($this->contract_price * $this->markup_percentage) / 100;
    }


    public function decreaseAvailability($quantity = 1)
    {
        if ($this->availability < $quantity) {
            return false;
        }

        $this->availability -= $quantity;
        return $this->save();
    }

    public function increaseAvailability($quantity = 1)
    {
        $this->availability += $quantity;
        return $this->save();
    }


    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [
            Carbon::parse($startDate)->format('Y-m-d'),
            Carbon::parse($endDate)->format('Y-m-d')
        ]);
    }

    public function scopeAvailable($query)
    {
        return $query->where('availability', '>', 0);
    }

    public function scopeMinimumAvailability($query, $pax)
    {
        return $query->where('availability', '>=', $pax);
    }


    public function scopeFuture($query)
    {
        return $query->where('date', '>=', now()->format('Y-m-d'));
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('date', Carbon::parse($date)->format('Y-m-d'));
    }

    public function scopeCheapestFirst($query)
    {
        return $query->orderBy('selling_price', 'asc');
    }


    public function scopeExpensiveFirst($query)
    {
        return $query->orderBy('selling_price', 'desc');
    }


    protected static function boot()
    {
        parent::boot();

        static::saving(function ($rate) {
            // Auto-calculate selling price if contract price and markup are provided
            if ($rate->contract_price && $rate->markup_percentage && !$rate->selling_price) {
                $rate->selling_price = $rate->contract_price + (($rate->contract_price * $rate->markup_percentage) / 100);
            }

            // Auto-calculate points if selling price is provided
            if ($rate->selling_price && !$rate->points) {
                $rate->points = round($rate->selling_price / 1.2);
            }

            // Auto-calculate selling price if points is provided
            if ($rate->points && !$rate->selling_price) {
                $rate->selling_price = $rate->points * 1.2;
            }
        });
    }
}
