<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomAmenity extends Model
{
    use HasFactory;

    protected $table = 'roomAmenities';

    protected $fillable = [
        'roomTypeId',
        'amenityId',
        'isHighlight',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'roomTypeId', 'id');
    }

    public function amenity()
    {
        return $this->belongsTo(Amenity::class, 'amenityId', 'id');
    }
}
