<?php

namespace Modules\MasayaPoints\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\MasayaPoints\Database\Factories\MasayaPointsPriceFactory;

class MasayaPointsPrice extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'from_points',
        'to_points',
        'increment_points_by',
        'extra_points_granted',
    ];

    // protected static function newFactory(): MasayaPointsPriceFactory
    // {
    //     // return MasayaPointsPriceFactory::new();
    // }
}
