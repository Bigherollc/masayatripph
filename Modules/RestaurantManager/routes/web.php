<?php

use Illuminate\Support\Facades\Route;
use Modules\RestaurantManager\Http\Controllers\Admin\RestaurantManagerController;
use Modules\RestaurantManager\Http\Controllers\Auth\RestaurantManagerAuthController;
use Modules\RestaurantManager\Http\Controllers\FetchRestaurantController;
use Modules\RestaurantManager\Http\Controllers\PartnerController;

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

    // Restaurant Manager Auth Routes
    Route::prefix('restaurant-manager')->name('restaurant-manager.')->group(function () {
        // Registration
        Route::get('register', [RestaurantManagerAuthController::class, 'showRegistrationForm'])->name('register');
        Route::post('register', [RestaurantManagerAuthController::class, 'register']);

        // Login/Logout
        Route::get('login', [RestaurantManagerAuthController::class, 'showLoginForm'])->name('loginForm');
        Route::post('login', [RestaurantManagerAuthController::class, 'login'])->name('login');
        Route::post('logout', [RestaurantManagerAuthController::class, 'logout'])->name('logout');

        // Dashboard (authenticated)
        Route::get('dashboard', [RestaurantManagerAuthController::class, 'dashboard'])
            ->middleware('auth')
            ->name('dashboard');

        // Vue-powered partner page
        Route::get('partner', PartnerController::class)->name('partner');
    });

    // Admin Area Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('restaurant-manager', RestaurantManagerController::class);
        Route::get('restaurant-search', FetchRestaurantController::class)->name('restaurant-search');
    });

});
