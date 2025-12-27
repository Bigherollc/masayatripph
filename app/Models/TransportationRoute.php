<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportationRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'transportation_id',
        'transportation_reference_id',
        'city',
        'approximate_time',
    ];

    public function transportation()
    {
        return $this->belongsTo(Transportation::class, 'transportation_id');
    }

    public function reference()
    {
        return $this->belongsTo(TransportationReference::class, 'transportation_reference_id');
    }
}
