<?php

use Illuminate\Support\Facades\Route;
use Modules\ModuleManager\Http\Controllers\ModuleManagerController;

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
    Route::prefix('module-manager')->name('module-manager.')->group(function () {
        Route::get('/', [ModuleManagerController::class, 'index'])->name('index');
    });
});
