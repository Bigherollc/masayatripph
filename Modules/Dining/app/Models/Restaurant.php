<?php

namespace Modules\Dining\Models;

use App\Models\Country;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Dining\Models\VoucherRestaurant;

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
        'isFeatured',
        'termsAndConditions',
        'slug'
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
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $appends = [
        'restaurant_image'
    ];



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
        return $this->hasMany(Menu::class);
    }

    public function vouchers()
    {
        return $this->hasMany(VoucherRestaurant::class);
    }

    public function schedules()
    {
        return $this->hasMany(RestaurantSchedule::class);
    }

    public function images()
    {
        return $this->hasMany(RestaurantImage::class);
    }

    public function featuredImage()
    {
        return $this->hasMany(RestaurantImage::class)->where('is_featured', 1);
    }

    public function additionalImages()
    {
        return $this->hasMany(RestaurantImage::class)->where('is_featured', 0);
    }

    public function scopeIsActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function getRestaurantImageAttribute()
    {
        $featuredImage = optional($this->featuredImage()->first())->path;
        $image = $featuredImage ?? $this->image;

        return $image ? getImageResource($image) : null;
    }

    public function restaurantImages()
    {
        return $this->images()
            ->get()
            ->sortByDesc('is_featured')
            ->values()
            ->map(function ($image) {
                $image->path = getImageResource($image->path);
                return $image;
            });
    }

    public function employees()
    {
        return $this->hasMany(\Modules\Admin\Models\Employee::class, 'restaurant_id');
    }
    public function restaurantManager()
    {
        return $this->hasOne(\Modules\RestaurantManagers\Models\RestaurantManager::class, 'restaurantId');
    }

    /**
     * Many-to-Many relationship with RestaurantManager
     */
    public function managers()
    {
        return $this->belongsToMany(
            \Modules\RestaurantManagers\Models\RestaurantManager::class,
            'restaurant_manager_restaurant',
            'restaurant_id',
            'restaurant_manager_id'
        );
    }
}
