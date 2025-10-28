<?php

use Illuminate\Support\Facades\Route;
use Modules\GeneralSetting\Http\Controllers\GeneralSettingController;

use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;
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

Route::group(['middleware' => 'auth:admin'], function () {
    Route::resource('general-setting', GeneralSettingController::class)->names('general-setting');
    Route::get('email-setting', [GeneralSettingController::class, 'emailSetting'])->name('email-setting');
    Route::get('footer-setting', [GeneralSettingController::class, 'footerSetting'])->name('footer-setting');
    Route::get('mail-chimp-setting', [GeneralSettingController::class, 'mailChimpSetting'])->name('mail-chimp-setting');
    Route::get('brevo-setting', [GeneralSettingController::class, 'brevoSetting'])->name('brevo-setting');
    // Route::post('newsletter-subscribe', [GeneralSettingController::class, 'subscribeOrUpdateNewsletter'])->name('newsletter-subscribe');
    // Route::post('newsletter-subscribe', [GeneralSettingController::class, 'addBrevoContact'])->name('newsletter-subscribe');
    // Route::get('email-setting', [GeneralSettingController::class, 'emailSetting'])->name('email-setting');
    Route::get('send-test-email', function () {
        Mail::to('reydanjohnbelen@gmail.com')->send(new TestMail());
        return "Test email sent successfully!";
    })->name('send-test-email');
    Route::get('social-login-setting', [GeneralSettingController::class, 'socialLoginSetting'])->name('social-login-setting');
});
Route::post('user-newsletter-subscribe', [GeneralSettingController::class, 'addBrevoContact'])->name('user-newsletter-subscribe');



