<?php

namespace Modules\Coupon\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Coupon\Database\Factories\UserCouponFactory;

class UserCoupon extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    // protected static function newFactory(): UserCouponFactory
    // {
    //     // return UserCouponFactory::new();
    // }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Each redeemed coupon belongs to a coupon.
     */
    public function coupon()
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }
}
