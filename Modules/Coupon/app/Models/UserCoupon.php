<?php

namespace Modules\Coupon\Models;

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
}
