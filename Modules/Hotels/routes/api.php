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


Route::get('/hotels', [HotelsController::class, 'list']);
Route::get('/hotels/details/{id}', [HotelsController::class, 'details']);
Route::get('/hotels/room/available', [HotelsController::class, 'roomAvailable']);

Route::middleware(['auth:sanctum'])->group(function () {
	Route::post('/hotels/book', [HotelsController::class, 'book']);
    Route::post('/hotels/process-booking', [HotelsController::class, 'processBooking']);
    Route::get('/hotels/transaction/{id}', [HotelsController::class, 'transaction']);
});
