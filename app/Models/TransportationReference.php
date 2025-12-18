<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportationReference extends Model
{
    use HasFactory;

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
        return $this->belongsTo(Transportation::class, 'transportation_id');
    }

    public function routes()
    {
        return $this->hasMany(TransportationRoute::class, 'transportation_reference_id', 'id');
    }
}
