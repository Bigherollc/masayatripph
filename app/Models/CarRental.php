<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarRental extends Model
{
    use HasFactory;

    protected $table = 'carRentals';

    protected $fillable = [
        'transportationId',
        'carModel',
        'plateNo',
        'carType',
        'capacity',
    ];

    public function transportation()
    {
        return $this->belongsTo(Transportation::class, 'transportationId', 'id');
    }
}
