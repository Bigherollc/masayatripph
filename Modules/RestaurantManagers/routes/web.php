<?php

use Illuminate\Support\Facades\Route;
use Modules\Dining\Http\Controllers\DiningController;
use Modules\Dining\Http\Controllers\RestaurantController;
use Modules\Dining\Http\Controllers\VoucherRestaurantController;
use Modules\RestaurantManagers\Http\Controllers\Admin\RestaurantManagersController;
use Modules\RestaurantManagers\Http\Controllers\Admin\UserRestaurantController;
use Modules\RestaurantManagers\Http\Controllers\Auth\RestaurantManagersAuthController;
use Modules\RestaurantManagers\Http\Controllers\FetchRestaurantController;
use Modules\RestaurantManagers\Http\Controllers\PartnerController;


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

Route::middleware('web')->group(function () {

    // Restaurant Manager Auth Routes (Partner Portal)
    Route::prefix('partner')->name('partner.')->group(function () {
        // Registration and Login (guest only)
        Route::middleware('restaurant_manager_guest')->group(function () {
            Route::get('register', [RestaurantManagersAuthController::class, 'showRegistrationForm'])->name('register');
            Route::post('register', [RestaurantManagersAuthController::class, 'register'])->name('register.submit');
            Route::get('login', [RestaurantManagersAuthController::class, 'showLoginForm'])->name('loginForm');
            Route::post('login', [RestaurantManagersAuthController::class, 'login'])->name('login');
        });

        // Logout and Dashboard (authenticated only - partner guard)
        Route::middleware('auth:partner')->group(function () {
            Route::post('logout', [RestaurantManagersAuthController::class, 'logout'])->name('logout');
            Route::get('dashboard', [RestaurantController::class, 'index'])->name('dashboard');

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

                    Route::get('qr', [DiningController::class, 'partner'])->name('qr');
            });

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
                Route::get('/export', 'exportRedeemed')->name('export');
            });

            Route::prefix('restaurant')->name('restaurant.')->group(function () {
                Route::get('personnel', [RestaurantManagersController::class, 'index'])->name('personnel.index');

                // Route::resource('managers', RestaurantManagersController::class);
                Route::resource('staff', UserRestaurantController::class)->only('index', 'create', 'store');
            });
        });
    });

});

// Admin Management Routes (separate from web middleware)
Route::middleware(['auth:admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('restaurant-managers', RestaurantManagersController::class);
        Route::get('restaurant-managers-livewire', [RestaurantManagersController::class, 'livewireIndex'])->name('restaurant-managers.livewire');
        Route::get('restaurant-personnel', [RestaurantManagersController::class, 'personnelManager'])->name('restaurant-personnel');
        Route::resource('user-restaurant', UserRestaurantController::class)->only('index', 'create', 'store');
        Route::get('restaurant-search', FetchRestaurantController::class)->name('restaurant-search');
    });
});
