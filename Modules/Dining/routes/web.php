<?php

use Illuminate\Support\Facades\Route;
use Modules\Dining\Http\Controllers\DiningController;
use Modules\Dining\Http\Controllers\FranchiseController;
use Modules\Dining\Http\Controllers\RestaurantController;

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


// Group routes under the 'dining' prefix
Route::prefix('dining')->group(function () {

    // Route to display the list of dining options
    Route::get('/', [DiningController::class, 'index'])->name('dining.index');

    // Group routes under the 'franchise' prefix within the 'dining' prefix
    Route::prefix('franchise')->group(function () {

        // Route to display the list of franchises
        Route::get('/', [FranchiseController::class, 'index'])->name('franchise.index');
        Route::post('/', [FranchiseController::class, 'store'])->name('franchise.store');
        Route::get('{id}/edit', [FranchiseController::class, 'edit'])->name('franchise.edit');
        Route::put('{id}', [FranchiseController::class, 'update'])->name('franchise.update');
        Route::delete('/{id}', [FranchiseController::class, 'destroy'])->name('franchise.destroy');
    });

    // Group routes under the 'restaurant' prefix within the 'dining' prefix
    Route::prefix('restaurant')->group(function () {

        // Route to display the list of restaurants
        Route::get('/', [RestaurantController::class, 'index'])->name('restaurant.index');
        Route::get('/create', [RestaurantController::class, 'create'])->name('restaurant.create');
        Route::post('/', [RestaurantController::class, 'store'])->name('restaurant.store');
        Route::get('{id}/edit', [RestaurantController::class, 'edit'])->name('restaurant.edit');
        Route::put('{id}', [RestaurantController::class, 'update'])->name('restaurant.update');
        // Route::delete('/{id}', [RestaurantController::class, 'destroy'])->name('restaurant.destroy');
    });
});
