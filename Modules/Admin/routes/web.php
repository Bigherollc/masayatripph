<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\EmployeeController;
use Modules\Admin\Http\Controllers\FetchRestaurantController;
use Modules\Admin\Http\Controllers\PartnerController;
use Modules\Admin\Http\Controllers\RestaurantManagerController;
use Modules\Dining\Http\Controllers\DiningController;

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
Route::prefix('admin')->group(function() {
    Route::controller(EmployeeController::class)
        ->name('admin.')
        ->prefix('employee')
        ->group(function () {
            Route::middleware(['auth:admin'])->group(function() {
                Route::get('profile', 'employeeProfile')->name('employee.profile');
            });
        });

    Route::get('/partner', [PartnerController::class, 'index'])->name('partner.index');

    // Route::resource('restaurant-manager', RestaurantManagerController::class);
    // Route::get('restaurant-manager/restaurant-list/{franchiseId}', [RestaurantManagerController::class, 'getRestaurant']);
    // Route::get('/restaurant-search', FetchRestaurantController::class);

    Route::controller(EmployeeController::class)
        ->name('admin.')
        ->prefix('employees')
        ->group(function () {
            Route::middleware(['auth:admin', 'can:users list'])->group(function() {
                Route::get('/', 'index')->name('employees.index');
                Route::get('/view/{id}', 'show')->name('employees.show');
            });

            Route::middleware(['auth:admin', 'can:users create'])->group(function() {
                Route::get('/create', 'create')->name('employees.create');
                Route::post('/store', 'store')->name('employees.store');
            });

            Route::middleware(['auth:admin', 'can:users update'])->group(function() {
                Route::get('/edit/{id}', 'edit')->name('employees.edit');
                Route::post('/update/{id}', 'update')->name('employees.update');
                Route::get('/activate/{id}', 'activate')->name('employees.activate');
                Route::get('/deactivate/{id}', 'deactivate')->name('employees.deactivate');
            });

            Route::middleware(['auth:admin', 'can:users delete'])->group(function() {
                Route::delete('/destroy/{id}', 'destroy')->name('employees.destroy');
            });
        });
});
