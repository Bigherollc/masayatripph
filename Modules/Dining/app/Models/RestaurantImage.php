<?php

namespace Modules\Dining\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Dining\Database\Factories\RestaurantImageFactory;

class RestaurantImage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['restaurant_id', 'path', 'file_name'];

    // protected static function newFactory(): RestaurantImageFactory
    // {
    //     // return RestaurantImageFactory::new();
    // }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
