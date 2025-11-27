<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    protected $table = 'roomTypes';

    protected $fillable = [
        'hotelId',
        'type',
        'bedConfiguration',
        'description',
        'minimumOccupants',
        'maximumOccupants',
        'adultMax',
        'childMax',
        'adultMin',
        'childMin',
        'status',
    ];

    protected  $appends = ['primary_image_url'];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function room()
    {
        return $this->hasMany(Room::class, 'roomTypeId', 'id');
    }

    public function roomImage()
    {
        return $this->hasMany(RoomImage::class, 'roomTypeId', 'id');
    }
    public function getPrimaryImageUrlAttribute()
    {
        $image = $this->roomImage()->latest()->first();

        if ($image && !empty($image->imagePath)) {
            return getImageResource($image->imagePath);
        }

        return null;
    }

    public function roomAmenity()
    {
        return $this->hasMany(RoomAmenity::class, 'roomTypeId', 'id');
    }
}
