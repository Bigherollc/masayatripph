<?php

use Illuminate\Support\Facades\Route;
use Modules\Hotels\Http\Controllers\Api\Admin\HotelsController;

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
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::controller(HotelsController::class)->prefix('hotel')->group(function () {
        Route::middleware(['permission:hotel management list,admin'])->group(function () {
            // Route::get('/', 'fetchAllHotel')->name('admin.hotel.fetchAll');
            // Route::get('/{id}', 'fetchHotel')->name('admin.hotel.fetchHotel');
            Route::get('/byProperty/{id?}', 'fetchAllHotelByProperty')->name('admin.hotel.fetchByProperty');
            Route::get('/overview', 'overviewHotel')->name('admin.hotel.overview');
            Route::get('fetch', 'fetch')->name('admin.hotel.fetch');
            Route::get('/name/{id}', 'fetchHotelName')->name('admin.hotel.fetchHotelName');
        });

        Route::middleware(['permission:hotel management create,admin'])->group(function () {
            Route::post('/store', 'storeHotel')->name('admin.hotel.store');
        });

        Route::middleware(['permission:hotel management update,admin'])->group(function () {
            Route::put('/set-feature/{id}', 'setFeature')->name('admin.hotel.setFeature');
            Route::put('/set-status/{id}', 'setStatus')->name('admin.hotel.setStatus');
            Route::put('/update/{id}', 'updateHotel')->name('admin.hotel.updateHotel');
            Route::put('/deactivate/{id}', 'deactivateHotel')->name('admin.hotel.deactivateHotel');
            Route::put('/activate/{id}', 'activateHotel')->name('admin.hotel.activateHotel');
            Route::put('/uploadContract/{id}', 'uploadContract')->name('admin.hotel.uploadContract');
            Route::put('/feature', 'featureHotels')->name('admin.hotel.featureHotels');
            Route::put('/addFeature/{id}', 'addFeature')->name('admin.hotel.addFeature');
            Route::put('/removeFeature/{id}', 'removeFeature')->name('admin.hotel.removeFeature');
        });

        Route::middleware(['permission:hotel management delete,admin'])->group(function () {
            Route::delete('/{id}', 'delete')->name('admin.hotel.delete');
            Route::delete('/bulk-delete/{ids}', 'bulkDelete')->name('admin.hotel.bulkDelete');
            Route::delete('/deleteImage/{id}', 'deleteImage')->name('admin.hotel.deleteImage');
            Route::delete('/delete/{id}', 'deleteHotel')->name('admin.hotel.deleteHotel');
        });        
    });
});