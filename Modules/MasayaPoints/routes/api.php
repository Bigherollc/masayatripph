<?php

use Illuminate\Support\Facades\Route;
use Modules\MasayaPoints\Http\Controllers\API\MasayaPointsController;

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
    Route::get('/masaya-points', [MasayaPointsController::class, 'points']);
	Route::get('/masaya-points/prices', [MasayaPointsController::class, 'prices']);
    Route::post('/masaya-points/purchase', [MasayaPointsController::class, 'purchase']);
    Route::post('/masaya-points/send-otp', [MasayaPointsController::class, 'sendOtp']);
    Route::post('/masaya-points/redeempoint', [MasayaPointsController::class, 'redeemPoint']);
});
