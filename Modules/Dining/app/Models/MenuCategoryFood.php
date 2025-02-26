<?php

namespace Modules\Dining\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Dining\Database\Factories\CategoryFoodFactory;

class MenuCategoryFood extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'menu_category_food';
    protected $fillable = [
        'menu_id',
        'category_food_id'
    ];

    public function menu()
    {
        return $this->belongsToMany(Menu::class);
    }

    public function categoryFood()
    {
        return $this->belongsTo(CategoryFood::class, 'category_food_id', 'id');
    }
}
