<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\PaymentGateway\Http\Controllers\API\PaymentMethodController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('payment-gateway')->group(function () {
    Route::get('/',[PaymentMethodController::class,'index']);
    Route::get('/{id}',[PaymentMethodController::class,'show']);
    Route::get('/bank/bank-info',[PaymentMethodController::class,'getBankInfo']);
    Route::post('/bank/payment-data-store',[PaymentMethodController::class, 'bankPaymentDataStore'])->middleware('auth:sanctum');
});
