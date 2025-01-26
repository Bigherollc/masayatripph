<?php

namespace Modules\MasayaPoints\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\MasayaPoints\Database\Factories\MasayaPointsFactory;

class MasayaPoints extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'total_points',
        'available_points',
        'used_points'
    ];
}
