<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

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

    public function travelPackage()
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id', 'id');
    }

}
