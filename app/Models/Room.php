<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
