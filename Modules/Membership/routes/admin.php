<?php

use Illuminate\Support\Facades\Route;
use Modules\Membership\Http\Controllers\MembershipPlanController;
use Modules\Membership\Http\Controllers\MembershipPrivilegesController;
use Modules\Membership\Http\Controllers\MembershipSettingController;
use Modules\Membership\Http\Controllers\MembershipUserController;

Route::group(['as' => 'admin.membership.', 'prefix' => 'admin/membership'], function () {
    Route::resource('plan', MembershipPlanController::class)->names('plans');
    Route::resource('privileges', MembershipPrivilegesController::class)->names('privileges');
    Route::resource('users', MembershipUserController::class)->names('users');
    Route::resource('settings', MembershipSettingController::class)->names('settings');
    Route::get('user/export', [MembershipUserController::class, 'exportMembershipUser'])->name('membership-user.export');
    Route::get('plans/export', [MembershipPlanController::class, 'exportMembershipPlans'])->name('membership-plan.export');
});
