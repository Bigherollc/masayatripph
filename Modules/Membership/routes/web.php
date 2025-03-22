<?php

use Illuminate\Support\Facades\Route;
use Modules\Membership\Http\Controllers\Frontend\MembershipFrontendController;

Route::group(['as' => 'membership.', 'prefix' => 'membership'], function () {
    Route::get('/', [MembershipFrontendController::class, 'index'])->name('index');
    Route::get('/sign-up', [MembershipFrontendController::class, 'signup'])->name('sign-up');
    Route::group(['middleware' => ['auth', 'customer']], function () {
        Route::get('/welcome', [MembershipFrontendController::class, 'welcome'])->name('welcome');
        Route::get('/my-account', [MembershipFrontendController::class, 'myAccount'])->name('my-account');
        Route::get('/my-account/{plan_id}/change-plan', [MembershipFrontendController::class, 'changePlan'])->name('changePlan');
        Route::get('/my-account/{plan_id}/buy-plan', [MembershipFrontendController::class, 'buyPlan'])->name('buyPlan');
    });
});
