<?php

use Illuminate\Support\Facades\Route;
use Modules\Room\Http\Controllers\RoomController;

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

Route::middleware(['auth:admin'])->prefix('v1')->group(function () {
    route::middleware(['permission:hotel management list,admin'])->group(function () {
        Route::post('hotel/{hotel}/room/room-types', [RoomController::class,'getRoomTypes']);
        Route::get('hotel/{hotel}/room/rate-plan', [RoomController::class,'getRatePlan']);
    });

    Route::middleware([
        'permission:hotel management create',
        'permission:hotel management update'
    ])->group(function () {
        Route::post('room/room-types/update', [RoomController::class,'saveRoomRate']);
        Route::post('room/room-types/bulk-update', [RoomController::class,'bulkUpdate']);
    });
});
