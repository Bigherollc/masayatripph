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

Route::middleware('auth')->group(function () {
    Route::prefix('menu')->name('new_menu.')->group(function () {
        Route::get('manager', [MenuPlusController::class, 'index'])->name('manager');
        Route::get('all', [MenuPlusController::class, 'all'])->name('all');
        Route::get('fetch', [MenuPlusController::class, 'menu'])->name('fetch');
        Route::post('store', [MenuPlusController::class, 'store'])->name('store');

        Route::prefix('location')->name('location.')->group(function () {
            Route::get('all', [MenuLocationController::class, 'all'])->name('all');
            Route::post('store', [MenuLocationController::class, 'store'])->name('store');
            Route::put('update', [MenuLocationController::class, 'update'])->name('update');
            Route::delete('{location}/destroy', [MenuLocationController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('active')->name('active.')->group(function () {
            Route::put('update', [MenuLocationController::class, 'updateActiveMenus'])->name('update');
        });

        Route::put('{menu}/update', [MenuPlusController::class, 'update'])->name('update');
        Route::delete('{menu}/destroy', [MenuPlusController::class, 'destroy'])->name('destroy');
        Route::get('sample-page', [MenuPlusController::class, 'sample'])->name('sample-page');
    });
});
