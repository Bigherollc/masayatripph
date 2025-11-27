<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HotelFacility extends Model
{
    use HasFactory;

    protected $table = 'hotelFacilities';

    protected $fillable = [
        'hotelId',
        'facilityId',
        'isHighlight',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facilityId', 'id');
    }
}
