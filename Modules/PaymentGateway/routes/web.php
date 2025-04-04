<?php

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

use Illuminate\Support\Facades\Route;
use Modules\PaymentGateway\Http\Controllers\FlutterwaveController;
use Modules\PaymentGateway\Http\Controllers\GooglePayController;
use Modules\PaymentGateway\Http\Controllers\InstamojoController;
use Modules\PaymentGateway\Http\Controllers\JazzCashController;
use Modules\PaymentGateway\Http\Controllers\MidtransController;
use Modules\PaymentGateway\Http\Controllers\PaymentGatewayController;
use Modules\PaymentGateway\Http\Controllers\PayPalController;
use Modules\PaymentGateway\Http\Controllers\PaystackController;
use Modules\PaymentGateway\Http\Controllers\PaytmController;
use Modules\PaymentGateway\Http\Controllers\PayUmoneyController;
use Modules\PaymentGateway\Http\Controllers\RazorpayController;
use Modules\PaymentGateway\Http\Controllers\StripeController;

Route::prefix('payment-gateway')->group(function () {
    Route::get('/', [PaymentGatewayController::class, 'index'])
        ->name('payment_gateway.index')
        ->middleware(['auth']);

    Route::post('/configuration', [PaymentGatewayController::class, 'configuration'])
        ->name('payment_gateway.configuration');
//        ->middleware('prohibited_demo_mode');
});

Route::post('/payment-gateway-activation', [PaymentGatewayController::class, 'activation'])
    ->name('update_payment_activation_status');
//    ->middleware(['permission', 'prohibited_demo_mode']);

Route::post('paypal-payment', [PayPalController::class, 'payment'])->name('paypal.payment');
Route::get('paypal-cancel', [PayPalController::class, 'paypalFailed'])->name('paypal.paypalFailed');
Route::get('paypal-payment/success', [PayPalController::class, 'paypalSuccess'])->name('paypal.paypalSuccess');

Route::get('stripe-payment', [StripeController::class, 'payment_page'])->name('stripe.payment_create');
Route::post('stripe-payment-store', [StripeController::class, 'stripePost'])->name('stripe.payment');

Route::get('pay-with-razorpay', [RazorpayController::class, 'payWithRazorpay'])->name('paywithrazorpay');
Route::post('razorpay-payment', [RazorpayController::class, 'payment'])->name('razorpay.payment');

Route::post('/paystack-payment', [PaystackController::class, 'redirectToGateway'])->name('paystack.payment');
Route::get('/paystack-redirect', [PaystackController::class, 'handleGatewayCallback'])->name('paystack.payment_redirect');

Route::post('/paytm-payment/status', [PaytmController::class, 'paymentCallback'])->name('paytm.payment_redirect_callback');
Route::get('/instamojo-payment/status', [InstamojoController::class, 'paymentSuccess'])->name('instamojo.payment_success');

Route::get('/midtrans-payment-success', [MidtransController::class, 'paymentSuccess'])->name('midtrans.payment_success');
Route::get('/midtrans-payment-failed', [MidtransController::class, 'paymentFailed'])->name('midtrans.payment_failed');

Route::get('/payumoney-payment-success', [PayUmoneyController::class, 'success'])->name('payumoney.success');
Route::get('/payumoney-payment-failed', [PayUmoneyController::class, 'failed'])->name('payumoney.failed');

Route::post('/jazzcash-payment-status', [JazzCashController::class, 'paymentStatus'])->name('jazzcash.payment_status');
Route::post('/googlePay-payment-status', [GooglePayController::class, 'paymentStatus'])->name('googlePay.payment_status');

Route::post('/flutterwave-pay', [FlutterwaveController::class, 'payment'])->name('flatterwave.payment');
Route::get('/flutterwave/callback', [FlutterwaveController::class, 'callback'])->name('flatterwave.callback');
