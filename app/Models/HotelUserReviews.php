<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelUserReviews extends Model
{
    use HasFactory;

    protected $table = 'hotelUserReviews';

    protected $fillable = [
        'hotelId',
        'userId',
        'review',
        'cleanliness',
        'facilities',
        'valueForMoney',
        'service',
        'location',
        'status',
        'roomTypeId',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }
}
