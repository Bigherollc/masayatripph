<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomDiscountRate extends Model
{
    use HasFactory;

    protected $table = 'roomDiscountRates';

    protected $fillable = [
        'hotelId',
        'discountName',
        'description',
        'rate',
        'validFrom',
        'validUntil',
        'status',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function room()
    {
        return $this->hasMany(Room::class, 'discountRateId', 'id');
    }
}
