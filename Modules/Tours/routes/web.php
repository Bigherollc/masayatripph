<?php

use Illuminate\Support\Facades\Route;
use Modules\Tours\Http\Controllers\AdminToursController;
use Modules\Tours\Http\Controllers\ToursController;
use Modules\Tours\Http\Controllers\TravelPackageRates;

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
Route::group(['middleware' => 'auth:admin'] ,function () {
    Route::group(['prefix' => 'admin'], function () {
        Route::group(['prefix' => 'tours'], function () {
            Route::get('/manage-tour/{travelPackageId}', [AdminToursController::class,'manageTour'])->name('travel-package-rates');
            Route::get('/{category?}/{subCategory?}/{touristType?}', [AdminToursController::class, 'index']);
            Route::get('/{category?}/{subCategory?}/{touristType?}/create', [AdminToursController::class, 'create']);
            Route::get('/{category?}/{subCategory?}/{touristType?}/{id}/edit', [AdminToursController::class, 'edit']);
            Route::post('/{category?}/{subCategory?}/{touristType?}', [AdminToursController::class, 'setFeatured']);
        });
    });
});

Route::group(['prefix' => 'tours'], function () {
    Route::get('/', [ToursController::class, 'index']);
    Route::get('/{id}', [ToursController::class, 'details']);
    // Route::get('/room/{id}', [HotelsController::class, 'room']);

    Route::middleware(['auth'])->group(function () {
        Route::get('/checkout/{id}', [ToursController::class, 'checkout']);
        // Route::get('/booking/details/{id}', [HotelsController::class, 'booking']);
        // Route::get('/booking/confirmation/{id}', [HotelsController::class, 'confirmation']);
    });
});
