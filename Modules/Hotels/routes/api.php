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

Route::get('/hotels', [HotelsController::class, 'getHotels']);

Route::get('/hotels/all', [HotelsController::class, 'all']);
Route::post('/hotels/customer-information', [HotelsController::class, 'saveCustomerInformation']);
Route::get('/hotels/search', [HotelsController::class, 'search']);
Route::post('/hotels/group-rates', [HotelsController::class, 'groupRates']);
Route::get('/hotels/details/{id}', [HotelsController::class, 'details']);
Route::get('/hotels/room/available', [HotelsController::class, 'roomAvailable']);
Route::get('/hotels/facilities', [HotelsController::class, 'facilities']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/hotels/bookings', [HotelsController::class, 'bookings']);
	Route::post('/hotels/book', [HotelsController::class, 'book']);
    Route::post('/hotels/process-booking', [HotelsController::class, 'processBooking']);
    Route::get('/hotels/transaction/{id}', [HotelsController::class, 'transaction']);
});
