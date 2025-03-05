<?php

namespace Modules\Dining\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Preference\Models\Currency;

// use Modules\Dining\Database\Factories\MenuFactory;

class Menu extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'menu';
    protected $fillable = [
        'restaurant_id',
        'currency_id',
        'created_by',
        'menu_category_food_id',
        'name',
        'image',
        'price',
        'capacity',
        'description',
        'image',
        'image_path'
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Dining\Database\Factories\MenuFactory::new();
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function categories()
    {
        return $this->belongsToMany(CategoryFood::class, 'menu_category_food', 'menu_id', 'category_food_id');
    }
}
