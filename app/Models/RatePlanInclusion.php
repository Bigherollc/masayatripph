<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RatePlanInclusion extends Model
{
    use HasFactory;

    protected $table = 'ratePlanInclusions';

    protected $fillable = [
        'ratePlanId',
        'amenityId',
    ];

    public function ratePlan()
    {
        return $this->belongsTo(RatePlan::class, 'ratePlanId', 'id');
    }

    public function amenity()
    {
        return $this->belongsTo(Amenity::class, 'amenityId', 'id');
    }
}
