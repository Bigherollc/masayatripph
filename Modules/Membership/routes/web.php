<?php

use Illuminate\Support\Facades\Route;
use Modules\Membership\Http\Controllers\MembershipPlanController;
use Modules\Membership\Http\Controllers\MembershipPrivilegesController;
use Modules\Membership\Http\Controllers\MembershipUserController;
use Modules\Membership\Http\Controllers\MembershipSettingController;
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

Route::group(['as'=>'admin.membership.','prefix' => 'admin/membership'], function () {
    Route::resource('plan',MembershipPlanController::class)->names('plans');
    Route::resource('privileges',MembershipPrivilegesController::class)->names('privileges');
    Route::resource('users',MembershipUserController::class)->names('users');
    Route::resource('settings',MembershipSettingController::class)->names('settings');
});
