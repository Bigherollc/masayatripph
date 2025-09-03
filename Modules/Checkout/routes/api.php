<?php

use Illuminate\Support\Facades\Route;
use Modules\Checkout\Http\Controllers\CheckoutController;
use Modules\Checkout\Http\Controllers\StripeController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::post('checkout/create-intent', [CheckoutController::class,'createIntent'])->name('checkout.create-intent');
    Route::post('pay/{id}/masaya-point', [CheckoutController::class,'payWithMasaya'])->name('pay.masaya');
    Route::get('checkout/get-intent/{id}', [CheckoutController::class,'getIntent'])->name('checkout.get-intent');
    Route::put('checkout/update-intent/{id}', [CheckoutController::class,'updateIntent'])->name('checkout.update-intent');
    Route::get('/user/coupons', [\Modules\Coupon\Http\Controllers\CouponController::class,'userCoupon'])->name('user.coupons');
    Route::get('/intent/transaction/{tran_id}/{intent_id}', [CheckoutController::class,'attachIntentId'])->name('intnet.coupons');
    Route::post('payment/initiate', [StripeController::class, 'initiatePayment']);
    Route::post('/stripe/get-session', [StripeController::class, 'getSession']);
    Route::post('/stripe/create-intent', [StripeController::class, 'createIntent']);
    Route::put('/stripe/update-intent/{id}', [StripeController::class, 'updateIntent']);
    Route::get('/stripe/get-key', [StripeController::class, 'getKey']);

});
Route::prefix('v1')->post('payment-webook', [CheckoutController::class,'handleAirwallex'])->name('payment.webook');
