<?php

use Illuminate\Support\Facades\Route;
use Modules\Dining\Http\Controllers\CategoryFoodController;
use Modules\Dining\Http\Controllers\CouponController;
use Modules\Dining\Http\Controllers\DiningController;
use Modules\Dining\Http\Controllers\FranchiseController;
use Modules\Dining\Http\Controllers\PartnerController;
use Modules\Dining\Http\Controllers\RestaurantController;
use Modules\Dining\Http\Controllers\MenuController;
use Modules\Dining\Http\Controllers\VoucherRestaurantController;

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

Route::prefix('dining')->middleware('auth:sanctum')->group(function () {
    Route::get('/checkout/{transactionId}', [DiningController::class, 'checkout'])->name('dining.checkout');
});

Route::middleware(['auth:admin'])->group(function () {
    // Group routes under the 'dining' prefix
    Route::prefix('dining')->group(function () {
        // Route::get('/checkout/{transactionId}', [DiningController::class, 'checkout'])->name('dining.checkout');

        // Route to display the list of dining options
        Route::get('/partner', [DiningController::class, 'partner'])->middleware('auth');

        // Group routes under the 'franchise' prefix within the 'dining' prefix
        Route::prefix('franchise')->group(function () {

            // Route to display the list of franchises
            Route::get('/', [FranchiseController::class, 'index'])->name('franchise.index');
            Route::post('/', [FranchiseController::class, 'store'])->name('franchise.store');
            Route::get('{id}/edit', [FranchiseController::class, 'edit'])->name('franchise.edit');
            Route::put('{id}', [FranchiseController::class, 'update'])->name('franchise.update');
            Route::delete('/{id}', [FranchiseController::class, 'destroy'])->name('franchise.destroy');
            Route::patch('{id}/activate', [FranchiseController::class, 'activate'])->name('franchise.activate');
            Route::patch('{id}/deactivate', [FranchiseController::class, 'deactivate'])->name('franchise.deactivate');
        });

        // Group routes under the 'restaurant' prefix within the 'dining' prefix
        // Route::prefix('restaurant')->group(function () {
        //     Route::get('/', [RestaurantController::class, 'index'])->name('restaurant.index');
        //     Route::get('create', [RestaurantController::class, 'create'])->name('restaurant.create');
        //     Route::post('/', [RestaurantController::class, 'store'])->name('restaurant.store');
        //     Route::get('{id}/edit', [RestaurantController::class, 'edit'])->name('restaurant.edit');
        //     Route::put('{id}', [RestaurantController::class, 'update'])->name('restaurant.update');
        //     Route::delete('{id}', [RestaurantController::class, 'destroy'])->name('restaurant.destroy');
        //     Route::patch('{id}/activate', [RestaurantController::class, 'activate'])->name('restaurant.activate');
        //     Route::patch('{id}/deactivate', [RestaurantController::class, 'deactivate'])->name('restaurant.deactivate');
        // });

        // Group routes under the 'menu' prefix within the 'dining' prefix
        Route::prefix('menu')->group(function () {

            // Route to display the list of menus
            Route::get('/', [MenuController::class, 'index'])->name('menu.index');
            Route::get('create', [MenuController::class, 'create'])->name('menu.create');
            Route::post('/', [MenuController::class, 'store'])->name('menu.store');
            Route::get('{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
            Route::put('{id}', [MenuController::class, 'update'])->name('menu.update');
            Route::delete('/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');
        });

        // Group routes under the 'categoryFood' prefix within the 'dining' prefix
        Route::prefix('categoryFood')->group(function () {

            // Route to display the list of menus
            Route::get('/', [CategoryFoodController::class, 'index'])->name('categoryFood.index');
            Route::get('create', [CategoryFoodController::class, 'create'])->name('categoryFood.create');
            Route::post('/', [CategoryFoodController::class, 'store'])->name('categoryFood.store');
            Route::get('{id}/edit', [CategoryFoodController::class, 'edit'])->name('categoryFood.edit');
            Route::put('{id}', [CategoryFoodController::class, 'update'])->name('categoryFood.update');
            Route::delete('/{id}', [CategoryFoodController::class, 'destroy'])->name('categoryFood.destroy');
        });

        // Route::prefix('vouchers')->group(function () {
        //     Route::get('/', [VoucherRestaurantController::class, 'index'])->name('restaurant.vouchers.index');
        //     Route::post('/', [VoucherRestaurantController::class, 'store'])->name('restaurant.vouchers.store');
        //     Route::patch('{id}/deactivate', [VoucherRestaurantController::class, 'deactivate'])->name('restaurant.vouchers.deactivate');
        //     Route::patch('{id}/activate', [VoucherRestaurantController::class, 'activate'])->name('restaurant.vouchers.activate');
        //     Route::get('{id}/edit', [VoucherRestaurantController::class, 'edit'])->name('restaurant.vouchers.edit');
        //     Route::put('{id}', [VoucherRestaurantController::class, 'update'])->name('restaurant.vouchers.update');
        //     Route::delete('{id}', [VoucherRestaurantController::class, 'destroy'])->name('restaurant.vouchers.destroy');
        //     Route::post('/bulk-action', [VoucherRestaurantController::class, 'bulkAction'])->name('restaurant.vouchers.bulk-action');
        // });


        /*
        |--------------------------------------------------------------------------
        | My Dining Routes - only Dining Admin can access
        |--------------------------------------------------------------------------
        */
        Route::prefix('myRestaurant')->group(function () {
            Route::get('/', [RestaurantController::class, 'restaurantDetails'])->name('restaurant.management.show');
            Route::get('/vouchers', [VoucherRestaurantController::class, 'voucherDetails'])->name('restaurant.management.vouchers');
        });

    });
});


// Group routes under the 'dining' prefix for guest users to access client side
Route::middleware(['auth:admin'])
    ->prefix('admin/dining')
    ->name('admin.dining.')
    ->controller(DiningController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}/show', 'show')->name('show');
        Route::get('/{id}/reservation', 'reservation')->name('reservation');

        // Group to display restaurant and restaurant vouchers on client side
        Route::prefix('restaurant')
            ->name('restaurant.')
            ->controller(RestaurantController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}/show', 'show')->name('show');
                Route::get('create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('{id}/edit', 'edit')->name('edit');
                Route::put('{id}', 'update')->name('update');
                Route::delete('{id}', 'destroy')->name('destroy');
                Route::patch('{id}/activate', 'activate')->name('activate');
                Route::patch('{id}/deactivate', 'deactivate')->name('deactivate');
        });

        // Route::prefix('partner')
        //     ->name('partner.')
        //     ->controller(PartnerController::class)
        //     ->group(function () {
        //         Route::get('/', 'index')->name('index');
        //     });

        // Group routes under the 'vouchers' prefix
        Route::prefix('vouchers')
        ->name('vouchers.')
        ->controller(VoucherRestaurantController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::patch('{id}/deactivate', 'deactivate')->name('deactivate');
            Route::patch('{id}/activate', 'activate')->name('activate');
            Route::get('{id}/edit', 'edit')->name('edit');
            Route::put('{id}', 'update')->name('update');
            Route::delete('{id}', 'destroy')->name('destroy');
            Route::post('/bulk-action', 'bulkAction')->name('bulk-action');
        });
});
