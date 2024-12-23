<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SetPasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
                ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    // Route::get('adminLogin', [AuthenticatedSessionController::class, 'create'])
    //             ->name('adminLogin');

    // Route::post('adminLogin', [LoginController::class, 'login'])
    //             ->name('adminLogin');

    Route::post('/', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
                ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
                ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
                ->name('password.reset');

    Route::get('customer/reset-password/{token}', [NewPasswordController::class, 'customerCreate'])
                ->name('customer.password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
                ->name('password.update');

    Route::post('customer/reset-password', [NewPasswordController::class, 'customerStore'])
                ->name('customer.password.update');

    Route::get('set-password/{token}', [SetPasswordController::class, 'create']);

    Route::post('set-password', [SetPasswordController::class, 'store'])
                ->name('password.set');

    Route::get('customer/set-password/{token}', [SetPasswordController::class, 'createCustomer']);

    Route::post('customer/set-password', [SetPasswordController::class, 'storeCustomer'])
                ->name('customer.password.set');

    Route::get('me/forgot-password', [PasswordResetLinkController::class, 'createCustomer'])
                ->name('forgot.password.request');

    Route::post('me/forgot-password', [PasswordResetLinkController::class, 'storeCustomer'])
                ->name('forgot-password.email');

});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [EmailVerificationPromptController::class, '__invoke'])
                ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
                ->middleware(['signed', 'throttle:6,1'])
                ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
                ->middleware('throttle:6,1')
                ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
                ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

//    Route::get('logout', [AuthenticatedSessionController::class, 'destroy'])
//                ->name('logout');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});
