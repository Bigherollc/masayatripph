<?php

namespace Modules\Dining\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Dining\Database\Factories\VoucherRestaurantFactory;

class VoucherRestaurant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'voucher_restaurant';
    protected $fillable = [
        'name',
        'unique',
        'validity_from',
        'validity_to',
        'masaya_points',
        'quantity',
        'restaurant_id',
        'status',
        'created_by',
        'discount_type',
        'discount_value',
        'selling_price',
        'usage_limit_coupon',
        'usage_limit_person',
        'description',
        'button_label',
        'image_path',
        'image_name',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
