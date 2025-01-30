<?php

use Illuminate\Support\Facades\Route;
use Modules\Preference\Http\Controllers\PreferenceController;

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

Route::group([], function () {
    Route::resource('preferences', PreferenceController::class)->names('preference');
    Route::get('set-locale/{lang}', \Modules\Preference\Http\Controllers\SetLocaleController::class);
    Route::get('set-currency/{currency}', \Modules\Preference\Http\Controllers\SetCurrencyController::class);
});
