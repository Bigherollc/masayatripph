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
        ->middleware(['auth:admin']);

    Route::post('/configuration', [PaymentGatewayController::class, 'configuration'])
        ->name('payment_gateway.configuration');
//        ->middleware('prohibited_demo_mode');
});

Route::post('/payment-gateway-activation', [PaymentGatewayController::class, 'activation'])
    ->name('update_payment_activation_status');
//    ->middleware(['permission', 'prohibited_demo_mode']);
