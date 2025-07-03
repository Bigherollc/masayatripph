<?php

use Illuminate\Support\Facades\Route;
use Modules\Preference\Http\Controllers\PreferenceController;
use Modules\Preference\Http\Controllers\LanguageController;
use Modules\Preference\Http\Controllers\CurrencyController;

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


Route::group(['as' => 'preference.', 'prefix' => 'preference', 'middleware' => 'auth:admin'], function () {
    Route::resource('preferences', PreferenceController::class)->names('preference');
    Route::resource('languages', LanguageController::class)->names('languages');
    Route::resource('currencies', CurrencyController::class)->names('currencies');
});
Route::middleware(['web'])->group(function () {
    Route::get('set-locale/{lang}', \Modules\Preference\Http\Controllers\SetLocaleController::class);
    Route::get('set-currency/{currency}', \Modules\Preference\Http\Controllers\SetCurrencyController::class);
});



