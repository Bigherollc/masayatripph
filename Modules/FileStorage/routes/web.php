<?php

use Illuminate\Support\Facades\Route;
use Modules\FileStorage\Http\Controllers\FileStorageController;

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

Route::group(['middleware' => 'auth'], function () {
    Route::prefix('file-storage')->group(function () {
        Route::get('', [FileStorageController::class, 'index'])->name('file-storage.index');
        Route::post('', [FileStorageController::class, 'store'])->name('file-storage.store');
    });
});
