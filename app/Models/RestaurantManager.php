<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Dining\Models\Restaurant;

class RestaurantManager extends Model
{
    /** @use HasFactory<\Database\Factories\RestaurantManagerFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'restaurant_id',
        'role',
        'permissions',
        'joined_date',
        'is_primary',
    ];

    protected $casts = [
        'joined_date' => 'date',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
