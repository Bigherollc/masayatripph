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
        // Route::get('/create', [FileStorageController::class, 'create'])->name('file-storage.create');
        // Route::post('/store', [FileStorageController::class, 'store'])->name('file-storage.store');
        // Route::get('/show/{id}', [FileStorageController::class, 'show'])->name('file-storage.show');
        // Route::get('/edit/{id}', [FileStorageController::class, 'edit'])->name('file-storage.edit');
        // Route::put('/update/{id}', [FileStorageController::class, 'update'])->name('file-storage.update');
        // Route::delete('/destroy/{id}', [FileStorageController::class, 'destroy'])->name('file-storage.destroy');
    });
});
