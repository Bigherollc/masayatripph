<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportationSchedule extends Model
{
    protected $fillable = [
        'transportation_id',
        'start_time',
    ];

    public function transportation()
    {
        return $this->belongsTo(Transportation::class);
    }
}
