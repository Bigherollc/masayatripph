<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\EmployeeController;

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
    Route::name('admin.')->group(function() {
        Route::resource('employees', EmployeeController::class);
        Route::prefix('employees')->group(function() {
            Route::get('/activate/{id}', [EmployeeController::class, 'activate'])->name('employees.activate');
            Route::get('/deactivate/{id}', [EmployeeController::class, 'deactivate'])->name('employees.deactivate');
        });
    });
});
