<?php

use Illuminate\Support\Facades\Route;
use Modules\Membership\Http\Controllers\MembershipPlanController;
use Modules\Membership\Http\Controllers\MembershipPrivilegesController;
use Modules\Membership\Http\Controllers\MembershipSettingController;
use Modules\Membership\Http\Controllers\MembershipUserController;

Route::group(['as' => 'admin.membership.', 'prefix' => 'admin/membership', 'middleware' => ['auth:admin']], function () {
    Route::middleware('can:membership plans list')->resource('plan', MembershipPlanController::class)->names('plans');
    Route::middleware('can:membership privileges list')->resource('privileges', MembershipPrivilegesController::class)->names('privileges');
    Route::middleware('can:membership users list')->resource('users', MembershipUserController::class)->names('users');
    Route::middleware('can:membership settings list')->resource('settings', MembershipSettingController::class)->names('settings');
});
