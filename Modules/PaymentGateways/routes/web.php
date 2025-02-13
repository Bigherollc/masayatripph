<?php

use Illuminate\Support\Facades\Route;
use Modules\PaymentGateways\Http\Controllers\PaymentGatewaysController;
use Modules\PaymentGateways\Http\Controllers\StripeWebhookController;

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

Route::group(['prefix' => 'payment-gateways'], function () {
    Route::middleware(['auth'])->group(function () {
        Route::get('/', [PaymentGatewaysController::class, 'index']);
    });

    Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleWebhook']);
});
