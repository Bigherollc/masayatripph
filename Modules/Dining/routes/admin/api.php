<?php

use Illuminate\Support\Facades\Route;
use Modules\Dining\Http\Controllers\RestaurantController;
use Modules\Dining\Http\Controllers\DiningController;
use Modules\Dining\Http\Controllers\VoucherRestaurantController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

// Route::group(['as' => 'admin.masaya-points.', 'prefix' => 'admin/masaya-points', 'middleware' => ['admin']], function () {


// Route::middleware('auth:admin')->prefix('v1')->name('admin.dining.')->group(function () {
//     Route::prefix('dining')->group(function () {
//         Route::get('/restaurants', [RestaurantController::class, 'list'])->name('restaurant.list');        
//         Route::get('/restaurants/all', [RestaurantController::class, 'restaurantResource'])->name('restaurant.resource');        

//         Route::group(['prefix' => 'partner', 'middleware' => ['auth:sanctum']], function () {    
//             Route::get('/voucher/{code}', [DiningController::class, 'getUserVoucher'])->name('user-voucher.get');
//             Route::post('/voucher/{userVoucher}', [DiningController::class, 'redeemUserVoucher'])->name('user-voucher.redeem');
//         });

//         Route::group(['prefix' => 'voucher', 'middleware' => ['auth:sanctum']], function () {    
//             Route::post('/buy', [VoucherRestaurantController::class, 'buy'])->name('restaurant-voucher.buy');
//         });
//     });
// });
