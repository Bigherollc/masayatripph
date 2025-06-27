<?php

use Illuminate\Support\Facades\Route;
use Modules\MenuPlus\Http\Controllers\MenuLocationController;
use Modules\MenuPlus\Http\Controllers\MenuPlusController;

/*
 *--------------------------------------------------------------------------
 * Web Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register web routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * contains the "web" middleware group. Now create something great!
 *
 */

Route::middleware('auth:admin')->group(function () {
    Route::prefix('menu')->name('new_menu.')->group(function () {
        Route::get('manager', [MenuPlusController::class, 'index'])->name('manager');
        Route::middleware('can:menu list')->get('all', [MenuPlusController::class, 'all'])->name('all');
        Route::middleware('can:menu list')->get('fetch', [MenuPlusController::class, 'menu'])->name('fetch');
        Route::middleware('can:menu store')->post('store', [MenuPlusController::class, 'store'])->name('store');

        Route::prefix('location')->name('location.')->group(function () {
            Route::middleware('can:menu location list')->get('all', [MenuLocationController::class, 'all'])->name('all');
            Route::middleware('can:menu location create')->post('store', [MenuLocationController::class, 'store'])->name('store');
            Route::middleware('can:menu location update')->put('update', [MenuLocationController::class, 'update'])->name('update');
            Route::middleware('can:menu location delete')->delete('{location}/destroy', [MenuLocationController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('active')->name('active.')->group(function () {
            Route::middleware('can:menu location update')->put('update', [MenuLocationController::class, 'updateActiveMenus'])->name('update');
        });

        Route::middleware('can:menu update')->put('{menu}/update', [MenuPlusController::class, 'update'])->name('update');
        Route::middleware('can:menu delete')->delete('{menu}/destroy', [MenuPlusController::class, 'destroy'])->name('destroy');
        Route::get('sample-page', [MenuPlusController::class, 'sample'])->name('sample-page');
    });
});
