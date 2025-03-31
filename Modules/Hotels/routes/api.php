<?php

use Illuminate\Support\Facades\Route;
use Modules\Hotels\Http\Controllers\Api\HotelsController;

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

Route::group(["prefix" => "hotels"], function () {
    Route::get('/', [HotelsController::class, 'getHotels']);
    Route::get('/all', [HotelsController::class, 'all']);
    Route::post('/customer-information', [HotelsController::class, 'saveCustomerInformation']);
    Route::get('/search', [HotelsController::class, 'search']);
    Route::post('/group-rates', [HotelsController::class, 'groupRates']);
    Route::get('/details/{id}', [HotelsController::class, 'details']);
    Route::get('/room/available', [HotelsController::class, 'roomAvailable']);
    Route::get('/facilities', [HotelsController::class, 'facilities']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::get('/bookings', [HotelsController::class, 'bookings']);
        Route::post('/book', [HotelsController::class, 'book']);
        Route::post('/process-booking', [HotelsController::class, 'processBooking']);
        Route::get('/transaction/{id}', [HotelsController::class, 'transaction']);
    });
});
