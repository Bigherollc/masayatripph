<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Dining\Models\Restaurant;

class DiningUser extends Model
{
    use HasFactory;

    protected $table = 'diningUsers';

    protected $fillable = [
        'restaurantId',
        'userId',
        'designation',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class, 'restaurantId', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId', 'id');
    }
}
