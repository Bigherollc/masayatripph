<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportationCategory extends Model
{
    use HasFactory;

    protected $table = 'transportationCategories';

    protected $fillable = [
        'transportationCategory',
        'status',
    ];

    public function transportation()
    {
        return $this->hasMany(Transportation::class, 'transportationCategoryId', 'id');
    }

    public static function carRental()
    {
        $category = TransportationCategory::where('transportationCategory', 'Car Rental')->first();

        return $category->id;
    }
}
