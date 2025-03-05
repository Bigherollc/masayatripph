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

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Dining\Database\Factories\CategoryFoodFactory::new();
    }

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_category_food', 'category_food_id', 'menu_id');
    }
}
