<?php

use App\Http\Controllers\Pages\RoomController;
use App\Http\Controllers\Pages\RoomDiscountRateController;
use App\Http\Controllers\Pages\RoomTypeController;
use App\Http\Controllers\Pages\TransactionController;
use Modules\Hotels\Http\Controllers\Admin\HotelsController;
use Modules\RatePlans\Http\Controllers\RatePlansController;

/*
|--------------------------------------------------------------------------
| Hotel Management, Room Rates, Room Types, Discount, Rate Plan Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->prefix('hotel')->group(function () {
    Route::controller(HotelsController::class)->group(function () {
        Route::middleware(['permission:hotel management list,admin'])->group(function () {
            Route::get('/', 'index');
            Route::get('/create', 'create');
            Route::get('/view/{id}', 'show');
            Route::get('/geocode-city', 'geocodeCity');
        });

        Route::middleware(['permission:hotel management create,admin'])->group(function () {
            Route::post('/store', 'store');
        });

        Route::middleware(['permission:hotel management update,admin'])->group(function () {
            Route::post('/update/{id}', 'update');
            Route::get('/deactivate/{id}', 'deactivate');
            Route::get('/activate/{id}', 'activate');
            Route::post('/deactivateMany', 'deactivateMany');            
            Route::post('/updateContract/{id}', 'updateContract');
            Route::post('/feature', 'featureHotels');
            Route::get('/addFeature/{id}', 'addFeatureHotel');
            Route::get('/removeFeature/{id}', 'removeFeature');
            Route::get('/contract/{id}', 'getHotelContract');
            Route::get('/download/contract/{id}', 'downloadContract');
        });

        Route::middleware(['permission:hotel management delete,admin'])->group(function () {
            Route::get('/delete/{id}', 'delete');
            Route::get('/image/delete/{id}', 'deleteImage');
        });        
        
        Route::get('/dashboard/{id}', 'dashboard');
    });

    Route::prefix('/bookings')->group(function () {
        Route::get('/{id?}', [TransactionController::class, 'getHotelBookings']);
        Route::post('/updateBooking/{id}', [TransactionController::class, 'updateBooking']);
    });

    // Route::prefix('/roomType')->controller(RoomTypeController::class)->group(function () {
    //     Route::get('/{hotelId}', 'index')->name('hotel.roomType');
    //     Route::get('/create/{hotelId}', 'create')->name('roomType.create');
    //     Route::post('/store/{hotelId}', 'store');
    //     Route::get('/view/{id}', 'show');
    //     Route::post('/update/{id}', 'update');
    //     Route::get('/delete/{id}', 'delete');
    //     Route::get('/activate/{id}', 'activate');
    //     Route::get('/deactivate/{id}', 'deactivate');
    //     Route::post('/deactivateMany', 'deactivateMany');
    // });

    Route::prefix('/room')->controller(RoomController::class)->group(function () {
        Route::middleware(['permission:hotel management list,admin'])->group(function () {
            Route::get('/{hotelId}', 'index')->name('hotel.room');
        });
        
        Route::get('/add/{hotelId}', 'add')->name('rooms.create');
        Route::post('/store/{hotelId}', 'store');
        Route::get('/{hotelId}/edit/{roomId}', 'edit')->name('rooms.edit');
        Route::post('/update/{hotelId}', 'update')->name('rooms.update');
        Route::get('/details/{hotelId}', 'details')->name('hotel.room.details');
        Route::post('/availability/store/{hotelId}', 'storeAvailability');
        Route::post('/availability/update/{hotelId}', 'updateAvailability')->name('rooms.update.availability');
        Route::post('/close/update/{hotelId}', 'updateCloseOut')->name('rooms.update.close');
        Route::post('/masayaPoints/store/{hotelId}', 'storeMasayaPoints');
        Route::post('/masayaPoints/update/{hotelId}', 'updateMasayaPoints')->name('rooms.update.masayaPoints');
        Route::get('/delete/{roomId}', 'delete')->name('rooms.delete');
        Route::get('/activate/{id}', 'activate');
        Route::get('/deactivate/{id}', 'deactivate');
        Route::post('/deactivateMany', 'deactivateMany');
    });

    Route::prefix('/contactPerson')->controller(HotelsController::class)->group(function () {
        Route::get('/delete', 'deleteContactPerson');
    });

    Route::prefix('/discount')->controller(RoomDiscountRateController::class)->group(function () {
        Route::middleware(['permission:hotel management list,admin'])->group(function () {
            Route::get('/{hotelId}', 'index')->name('hotel.discount');
            Route::get('/create/{hotelId}', 'create');
            Route::get('/view/{id}', 'show');
        });
        
        Route::post('/store/{hotelId}', 'store');
        Route::post('/update/{id}', 'update');
        Route::get('/delete/{id}', 'destroy');
        Route::get('/activate/{id}', 'activate');
        Route::get('/deactivate/{id}', 'deactivate');
    });

    Route::prefix('/ratePlan')->controller(RatePlansController::class)->group(function () {
        Route::get('/{hotelId}', 'index');
        Route::get('/create/{hotelId}', 'create');
        Route::post('/store/{hotelId}', 'store');
        Route::get('/view/{id}/{hotelId}', 'show');
        Route::post('/update/{id}', 'update');
        Route::get('/delete/{id}', 'delete');
    });
});