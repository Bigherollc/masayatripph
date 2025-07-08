<?php

use Illuminate\Support\Facades\Route;
use Modules\RestaurantManagers\Http\Controllers\RestaurantManagersController;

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

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('restaurantmanagers', RestaurantManagersController::class)->names('restaurantmanagers');
});
