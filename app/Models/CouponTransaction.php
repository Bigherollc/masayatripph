<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Coupon\Models\Coupon;
use Modules\Coupon\Models\UserCoupon;

class CouponTransaction extends Model
{
    protected $fillable = [
        'user_id',
        'coupon_id',
        'user_coupon_id',
        'status'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    public function userCoupon()
    {
        return $this->belongsTo(UserCoupon::class);
    }
}
