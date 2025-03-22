<?php

namespace Modules\Dining\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Dining\Database\Factories\RestaurantScheduleFactory;

class RestaurantSchedule extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'restaurant_schedule';
    protected $fillable = [
        'restaurant_id',
        'days',
        'opening_times',
        'closing_times',
        'is_24_7'
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Dining\Database\Factories\RestaurantScheduleFactory::new();
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurant_id', 'id');
    }
}
