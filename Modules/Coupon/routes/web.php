<?php

use Illuminate\Support\Facades\Route;
use Modules\Coupon\Http\Controllers\CouponController;
use Modules\Coupon\Http\Controllers\CouponCategoryController;
use Modules\Coupon\Http\Controllers\CouponRedeemController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => 'auth:admin'], function () {
    Route::resource('coupon/category', CouponCategoryController::class)->names('coupon.category');
    Route::resource('coupons', CouponController::class)->names('coupons');

    Route::get('coupon-redemption', [CouponRedeemController::class, 'index'])->name('coupon.redemptions');
    Route::get('export/redemption-list', [CouponRedeemController::class, 'exportRedemptionData'])->name('export.redemptions');

});

Route::get('coupons-and-deals', [CouponController::class,'couponsAndDeals'])->name('coupons-and-deals');
