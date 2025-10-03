<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelRate extends Model
{
    protected $table = 'travel_rates';
    protected $fillable = [
        'travel_package_id',
        'availability',
        'date',
        'currency',
        'contract_price',
        'markup_percentage',
        'selling_price',
        'points',
    ];
}
