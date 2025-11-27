<?php

use Illuminate\Support\Facades\Route;
use Modules\Tours\Http\Controllers\API\ToursController;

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

Route::group(['prefix' => 'tours'], function () {
    Route::get('/search', [ToursController::class, 'search']);
    Route::get('/locations', [ToursController::class, 'locations']);
    Route::get('/inclusions', [ToursController::class, 'inclusions']);
    Route::get('/{id}', [ToursController::class, 'tourDetails']);

    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/checkout', [ToursController::class, 'checkout']);
        Route::get('/transaction/{id}', [ToursController::class, 'transactionDetails']);
        Route::post('/process-booking', [ToursController::class, 'processBooking']);
    });
});

