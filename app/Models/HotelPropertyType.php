<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelPropertyType extends Model
{
    use HasFactory;

    protected $table = 'hotelPropertyTypes';

    protected $fillable = [
        'propertyType',
    ];

    public function hotel()
    {
        return $this->hasMany(Hotel::class, 'propertyTypeId', 'id');
    }
}
