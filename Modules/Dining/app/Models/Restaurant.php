<?php

namespace Modules\Dining\Models;

use App\Models\Country;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Dining\Database\Factories\RestaurantFactory;

class Restaurant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'restaurant';
    protected $fillable = [
        'name',
        'street_address',
        'city',
        'description',
        'email',
        'is_active',
        'is_featured',
        'longitude',
        'latitude',
        'contract_expiration',
        'country_id',
        'franchise_id',
    ];

    // protected static function newFactory(): RestaurantFactory
    // {
    //     // return RestaurantFactory::new();
    // }

    public function franchise()
    {
        return $this->belongsTo(Franchise::class, 'franchise_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function menu()
    {
        return $this->hasMany(Menu::class, 'restaurant_id', 'id');
    }
}
