<?php

use Illuminate\Support\Facades\Route;
use Modules\MasayaPoints\Http\Controllers\Member\MasayaPointsController;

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

Route::group(['prefix' => 'masaya-points'], function () {
    Route::middleware(['auth'])->group(function () {
        // Route::get('/purchase', [MasayaPointsController::class, 'index']);
    });
    Route::get('/purchase/{id}', [MasayaPointsController::class, 'purchase']);
    Route::get('/stripe/purchase/{id}', [MasayaPointsController::class, 'stripePurchase']);
});
