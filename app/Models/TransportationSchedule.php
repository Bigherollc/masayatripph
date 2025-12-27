<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportationSchedule extends Model
{
    protected $fillable = [
        'transportation_id',
        'starting_point',
        'end_point',
        'city',
        'country',
        'start_time',
        'end_time',
    ];

    public function transportation()
    {
        return $this->belongsTo(Transportation::class);
    }
}
