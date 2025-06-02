<?php

use Illuminate\Support\Facades\Route;
use Modules\StorageSetting\Http\Controllers\StorageSettingController;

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

Route::group(['middleware' => 'permission:roles list,admin'], function () {
    Route::resource('storage-settings', StorageSettingController::class)->names('storage-setting');
});
