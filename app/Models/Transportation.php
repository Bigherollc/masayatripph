<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transportation extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucherId',
        'merchantId',
        'transportationCategoryId',
        'startingPoint',
        'endPoint',
        'startTime',
        'endTime',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucherId', 'id');
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchantId', 'id');
    }

    public function transportationCategory()
    {
        return $this->belongsTo(TransportationCategory::class, 'transportationCategoryId', 'id');
    }

    public function carRental()
    {
        return $this->hasOne(CarRental::class, 'transportationId', 'id');
    }

    public function schedules()
    {
        return $this->hasMany(TransportationSchedule::class, 'transportation_id', 'id');
    }

    public function routes()
    {
        return $this->hasMany(TransportationRoute::class, 'transportation_id', 'id');
    }

    public function references()
    {
        return $this->hasMany(TransportationReference::class, 'transportation_id', 'id');
    }
}
