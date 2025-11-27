<?php

use Illuminate\Support\Facades\Route;
use Modules\Hotels\Http\Controllers\HotelsController;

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

Route::group(['prefix' => 'hotels'], function () {
    Route::get('/', [HotelsController::class, 'index']);
    Route::get('/{id}', [HotelsController::class, 'show']);
    Route::get('/room/{id}', [HotelsController::class, 'room']);

    Route::middleware(['auth'])->group(function () {
        Route::get('/checkout/{id}', [HotelsController::class, 'checkout']);
        Route::get('/checkout/{id}/customer-information', [HotelsController::class, 'customerInformation']);
        Route::get('/checkout/{id}/payment-information', [HotelsController::class, 'paymentInformation']);
        Route::get('/checkout/{id}/cooking-confirmed', [HotelsController::class, 'bookingConfirmed']);
        Route::get('/booking/details/{id}', [HotelsController::class, 'booking']);
        Route::get('/booking/confirmation/{id}', [HotelsController::class, 'confirmation']);

        Route::get('/delete/{id}', [HotelsController::class, 'delete']);
        Route::get('/bulk-delete/{ids}', [HotelsController::class, 'bulkDelete']);
        Route::get('/set-feature/{id}', [HotelsController::class, 'setFeature']);
    });
});
