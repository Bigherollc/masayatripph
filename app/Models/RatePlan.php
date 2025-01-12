<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RatePlan extends Model
{
    use HasFactory;

    protected $table = 'ratePlans';

    protected $fillable = [
        'hotelId',
        'planName',
        'validFrom',
        'validUntil',
        'status',
    ];

    public function inclusion()
    {
        return $this->hasMany(RatePlanInclusion::class, 'ratePlanId', 'id');
    }

    public function room()
    {
        return $this->hasMany(Room::class, 'ratePlanId', 'id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'id');
    }
}
