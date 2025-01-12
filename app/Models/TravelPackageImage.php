<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelPackageImage extends Model
{
    use HasFactory;

    protected $table = 'travelPackageImages';

    protected $fillable = [
        'travelPackageId',
        'imagePath',
        'status',
        'isPrimary',
    ];

    public function travelPackage()
    {
        return $this->belongsTo(TravelPackage::class, 'travelPackageId', 'id');
    }
}
