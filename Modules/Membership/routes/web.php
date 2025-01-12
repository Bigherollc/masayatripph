<?php

use Illuminate\Support\Facades\Route;
use Modules\Membership\Http\Controllers\Frontend\MembershipFrontendController;

Route::group(['as' => 'membership.', 'prefix' => 'membership'], function () {
    Route::get('/', [MembershipFrontendController::class, 'index'])->name('index');
    Route::get('/sign-up/{id}', [MembershipFrontendController::class, 'signup'])->name('sign-up');
    Route::get('/welcome', [MembershipFrontendController::class, 'welcome'])->name('welcome');
});
