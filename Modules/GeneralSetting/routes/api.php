<?php

use Illuminate\Support\Facades\Route;
use Modules\GeneralSetting\Http\Controllers\GeneralSettingController;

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

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('generalsetting', GeneralSettingController::class)->names('generalsetting');
    // Route::post('newsletter-subscribe', [GeneralSettingController::class, 'subscribeOrUpdateNewsletter'])->name('newsletter-subscribe');
    Route::post('newsletter-subscribe', [GeneralSettingController::class, 'addBrevoContact'])->name('newsletter-subscribe');

    //Social Logins
    Route::post('social-login', [GeneralSettingController::class, 'updateSocialLogin'])->name('social-login');
});
