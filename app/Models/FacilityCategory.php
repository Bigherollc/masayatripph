<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacilityCategory extends Model
{
    use HasFactory;

    protected $table = 'facilityCategories';

    protected $fillable = [
        'icon',
        'category',
    ];

    public function facility()
    {
        return $this->hasMany(Facility::class, 'categoryId', 'id')->select(['id', 'facility', 'categoryId']);
    }
    public function facilities()
    {
        return $this->hasMany(Facility::class, 'categoryId', 'id')->select(['id', 'facility', 'categoryId']);
    }
}
