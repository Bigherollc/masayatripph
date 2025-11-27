<?php

use Illuminate\Support\Facades\Route;
use Modules\RoomTypes\Http\Controllers\RoomTypesController;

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

Route::middleware(['auth:admin'])->prefix('hotel')->group(function () {
    // Route::resource('roomtypes', RoomTypesController::class)->names('roomtypes');

    Route::prefix('/roomType')->controller(RoomTypesController::class)->group(function () {
        Route::get('/{hotelId}', 'index')->name('hotel.roomType');
        Route::get('/create/{hotelId}', 'create')->name('roomType.create');
        Route::post('/store/{hotelId}', 'store');
        Route::get('/{hotelId}/view/{id}', 'show');
        Route::post('/update/{id}', 'update');
        Route::get('/delete/{id}', 'delete');
        Route::get('/activate/{id}', 'activate');
        Route::get('/deactivate/{id}', 'deactivate');
        Route::post('/deactivateMany', 'deactivateMany');
    });
});
