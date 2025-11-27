<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelGroup extends Model
{
    use HasFactory;

    protected $table = 'hotelGroups';

    protected $fillable = [
        'hotelGroup',
    ];

    public function hotel()
    {
        return $this->hasMany(Hotel::class, 'hotelGroupId', 'id');
    }

    public function hotelUser()
    {
        return $this->hasMany(HotelUser::class, 'hotelGroupId', 'id');
    }
}
