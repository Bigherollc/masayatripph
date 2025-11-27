<?php

use Illuminate\Support\Facades\Route;
use Modules\Dashboard\Http\Controllers\DashboardController;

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

Route::prefix('dashboard')->middleware('auth:admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/hotels', [DashboardController::class, 'hotelDashboard'])->name('dashboard');
    Route::get('/hotels/{id}', [DashboardController::class, 'hotelDashboardById'])->name('hotel.dashboard');
    Route::get('/tours', [DashboardController::class, 'tourDashboard'])->name('tours.dashboard');
});