<?php

namespace App\Models;

use App\Services\MasayaServices;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotelId',
        'roomTypeId',
        'ratePlanId',
        'date',
        'availability',
        'contractPrice',
        'markupPercentage',
        'sellingPrice',
        'discountRateId',
        'masayaPoints',
        'highlight',
        'status',
        'currency',
    ];

    protected $appends = [
        'converted_price',
        'encrypted_id',
        'calculated_masaya_points'
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'roomTypeId', 'id');
    }

    public function roomPhoto()
    {
        return $this->hasMany(RoomPhoto::class, 'roomId', 'id');
    }

    public function transactionHotelDetail()
    {
        return $this->hasMany(TransactionHotelDetail::class, 'roomId', 'id');
    }

    public function discountRate()
    {
        return $this->belongsTo(RoomDiscountRate::class, 'discountRateId', 'id');
    }

    public function roomActionHistory()
    {
        return $this->hasMany(RoomActionHistory::class, 'roomId', 'id');
    }

    public function ratePlan()
    {
        return $this->belongsTo(RatePlan::class, 'ratePlanId', 'id');
    }

    /**
     * Accessor for dynamically calculating converted price.
     *
     * @return string
     */
    public function getConvertedPriceAttribute()
    {
        $masayaService = new MasayaServices();

        // Ensure price exists before conversion
        if (!isset($this->attributes['sellingPrice']) || $this->attributes['sellingPrice'] <= 0) {
            return '0.00';
        }

        return $masayaService->convert($this->attributes['sellingPrice'])->format();
    }

    public function getConvertedPriceRawAttribute()
    {
        $masayaService = new MasayaServices();

        // Ensure price exists before conversion
        if (!isset($this->attributes['sellingPrice']) || $this->attributes['sellingPrice'] <= 0) {
            return '0.00';
        }

        return $masayaService->convertValue($this->attributes['sellingPrice']);
    }

    public function getEncryptedIdAttribute()
    {
        return Crypt::encryptString($this->id);
    }

    protected static function boot()
    {
        parent::boot();

//        // Automatically recalculate masayaPoints when retrieving from database
//        static::retrieved(function ($room) {
//            $calculatedPoints = $room->calculateMasayaPoints();
//
//            // Only update if the calculated value is different from the stored value
//            if ($room->masayaPoints != $calculatedPoints) {
//                $room->masayaPoints = $calculatedPoints;
//                $room->save(); // Persist the new value to the database
//            }
//        });
    }

    /**
     * Compute masayaPoints based on contractPrice & markupPercentage.
     *
     * @return int
     */
    public function calculateMasayaPoints()
    {
        $contractPrice = $this->contractPrice ?? 0;
        $markupPercentage = $this->markupPercentage ?? 0;
        $markupValue = ($markupPercentage / 100) * $contractPrice;

        return round(($contractPrice + $markupValue) / 1.2);
    }

    public function getCalculatedMasayaPointsAttribute()
    {
        $contractPrice = $this->contractPrice ?? 0;
        $markupPercentage = $this->markupPercentage ?? 0;
        $markupValue = ($markupPercentage / 100) * $contractPrice;
        $points = round(($contractPrice + $markupValue) / 1.2);

        return number_format($points);
    }

    public function scopeAvailableWithin($query, $startDate, $endDate, $requestedCount)
    {
        return $query->whereRaw('
            availability - (
                SELECT IFNULL(SUM(thd.count), 0)
                FROM transactionHotelDetails thd
                WHERE thd.roomId = rooms.id
                AND thd.checkIn <= ?
                AND thd.checkOut > ?
            ) >= ?', [$endDate, $startDate, $requestedCount]);
    }
}
