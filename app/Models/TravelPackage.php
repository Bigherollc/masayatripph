<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TravelPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'travelPackages';

    protected $fillable = [
        'voucherId',
        'merchantId',
        'type',
        'touristCategory',
        'tourCategory',
        'tourSubCategory',
        'accommodation',
        'transportation',
        'itinerary',
        'latitude',
        'longitude',
        'isFeatured'
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchantId', 'id');
    }

    public function image()
    {
        return $this->hasMany(TravelPackageImage::class, 'travelPackageId', 'id');
    }

    public function transactionTravelPackageDetail()
    {
        return $this->hasMany(TransactionTravelPackageDetail::class, 'travelPackageId', 'id');
    }

    public function image_thumbnail()
    {
        $image = $this->image()->first();

        return $image ? $image->imagePath : null;
    }

    public function rates()
    {
        return $this->hasMany(TravelRate::class, 'travel_package_id', 'id');
    }


    public function getRateForDate($date)
    {
        return $this->rates()
            ->where('date', Carbon::parse($date)->format('Y-m-d'))
            ->where('availability', '>', 0)
            ->first();
    }


    public function getAvailableRatesForRange($startDate, $endDate)
    {
        return $this->rates()
            ->whereBetween('date', [
                Carbon::parse($startDate)->format('Y-m-d'),
                Carbon::parse($endDate)->format('Y-m-d')
            ])
            ->where('availability', '>', 0)
            ->orderBy('date')
            ->get();
    }


    public function getLowestRateInRange($startDate, $endDate)
    {
        return $this->rates()
            ->whereBetween('date', [
                Carbon::parse($startDate)->format('Y-m-d'),
                Carbon::parse($endDate)->format('Y-m-d')
            ])
            ->where('availability', '>', 0)
            ->orderBy('selling_price', 'asc')
            ->first();
    }

    public function hasAvailability($date, $pax = 1)
    {
        $rate = $this->rates()
            ->where('date', Carbon::parse($date)->format('Y-m-d'))
            ->first();

        return $rate && $rate->availability >= $pax;
    }

    public function getAvailableDates($startDate, $endDate)
    {
        return $this->rates()
            ->whereBetween('date', [
                Carbon::parse($startDate)->format('Y-m-d'),
                Carbon::parse($endDate)->format('Y-m-d')
            ])
            ->where('availability', '>', 0)
            ->pluck('date')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->toArray();
    }

    public function scopeWithRatesForDate($query, $date)
    {
        return $query->whereHas('rates', function ($q) use ($date) {
            $q->where('date', Carbon::parse($date)->format('Y-m-d'))
                ->where('availability', '>', 0);
        });
    }

    public function scopeWithAvailability($query, $date, $pax)
    {
        return $query->whereHas('rates', function ($q) use ($date, $pax) {
            $q->where('date', Carbon::parse($date)->format('Y-m-d'))
                ->where('availability', '>=', $pax);
        });
    }


    public function scopeFeatured($query)
    {
        return $query->where('isFeatured', 1);
    }


    public function scopeByTourCategory($query, $category)
    {
        return $query->where('tourCategory', $category);
    }

    public function scopeByTouristCategory($query, $category)
    {
        return $query->where('touristCategory', $category);
    }
}
