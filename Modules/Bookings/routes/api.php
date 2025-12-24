<?php

use Illuminate\Support\Facades\Route;
use Modules\Bookings\Http\Controllers\API\BookingsController;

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

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/bookings', [BookingsController::class, 'bookings']);
    Route::get('/transactions', [BookingsController::class, 'transactions']);
    Route::get('/bookings/details/{id}', [BookingsController::class, 'details']);
    Route::post('/bookings/cancel/{id}', [BookingsController::class, 'cancel']);
    Route::post('/bookings/send-receipt/{id}', [BookingsController::class, 'sendReceipt']);
    Route::get('/hotels/{id}/rooms', [\App\Http\Controllers\HotelController::class, 'getRooms']);
});
