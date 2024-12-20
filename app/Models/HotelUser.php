<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelUser extends Model
{
    use HasFactory;

    protected $table = 'hotelUsers';
    protected $fillable = [
        'hotelId',
        'userId',
        'designation'
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
