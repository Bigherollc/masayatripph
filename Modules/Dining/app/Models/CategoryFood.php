<?php

namespace Modules\Dining\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Dining\Database\Factories\CategoryFoodFactory;

class CategoryFood extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'category_food';
    protected $fillable = [
        'name'
    ];

    protected static function newFactory(): CategoryFoodFactory
    {
        return CategoryFoodFactory::new();
    }

    public function menu()
    {
        return $this->belongsToMany(Menu::class);
    }
}
