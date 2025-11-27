<?php

use Illuminate\Support\Facades\Route;
use Modules\Community\Http\Controllers\CategoryController;
use Modules\Community\Http\Controllers\CommunityController;
use Modules\Community\Http\Controllers\PostController;
use Modules\Community\Http\Controllers\PostPointsController;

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

// Route::group([], function () {
//     Route::resource('community', CommunityController::class)->names('community');
// });

Route::group(['middleware' => 'auth:admin'], function () {
    Route::group(['prefix' => 'admin'], function () {
        Route::resource('community', PostController::class)->names('community');
        Route::resource('community-category', CategoryController::class)->names('community.category');
        Route::resource('community-point-summary', PostPointsController::class)->names('community.point-summary');
        Route::get('points/export', [PostPointsController::class, 'exportPoints'])->name('points.export');

    });
});
