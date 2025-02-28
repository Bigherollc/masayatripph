<?php

namespace Modules\Dining\Models;

use App\Models\Country;
use App\Models\Voucher;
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
        'city',
        'contact_email',
        'contact_number',
        'contact_person',
        'contract_expiration',
        'contract_file',
        'contract_file_path',
        'country_id',
        'description',
        'email',
        'franchise_id',
        'image',
        'image_path',
        'is_active',
        'is_featured',
        'latitude',
        'longitude',
        'name',
        'street_address',
    ];

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Modules\Dining\Database\Factories\RestaurantFactory::new();
    }

    /**
     *  Custom Methods
     */

    public function activate()
    {
        $this->is_active = true;
        $this->save();
    }

    public function deactivate()
    {
        $this->is_active = false;
        $this->save();
    }

    /**
     * Relationships
     */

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

    public function vouchers()
    {
        return $this->hasMany(Voucher::class, 'restaurant_id', 'id');
    }

    public function schedules()
    {
        return $this->hasMany(RestaurantSchedule::class);
    }

    public function images()
    {
        return $this->hasMany(RestaurantImage::class);
    }
}
