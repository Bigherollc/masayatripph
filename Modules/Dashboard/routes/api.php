<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\Http\Controllers\DashboardController;
use Modules\Dashboard\Http\Controllers\Api\HotelDashboardApiController;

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
    Route::prefix('dashboard')->group(function () {
        Route::get('{type}/get-stat-data',[HotelDashboardApiController::class,'getStatData'])->name('dashboard.getStatData');
        Route::get('get-graph-data',[HotelDashboardApiController::class,'getGraphData'])->name('dashboard.getGraphData');
    });
});
