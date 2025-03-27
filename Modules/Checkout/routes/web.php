<?php

use Illuminate\Support\Facades\Route;
use Modules\Checkout\Http\Controllers\CheckoutController;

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

Route::group([], function () {
    Route::resource('checkout', CheckoutController::class)->names('checkout');
    Route::get('/airwallex/transaction/complete', [CheckoutController::class,'success'])->name('airwallex.transaction.complete');
    Route::get('/pay/{id}/masaya-point-success', [CheckoutController::class,'success'])->name('pay.masaya.success');
    Route::get(config('airwallex.return_url').'/{id}', [CheckoutController::class,'paymentSuccess'])->name('checkout.success');
    Route::get('/checkout/cancel-booking/{id}', [CheckoutController::class,'cancelBooking'])->name('checkout.cancelBooking');
    Route::get('/stripe/{transactionId}/checkout/{intentID}/success', [\Modules\Checkout\Http\Controllers\StripeController::class,'paymentSuccess'])->name('stripe.checkout.success');

});
