<?php

use Illuminate\Support\Facades\Route;
use Modules\EmailTemplates\Http\Controllers\EmailTemplatesController;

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
    Route::get('email-templates', [EmailTemplatesController::class, 'index'])->name('email-templates');
    Route::get('show-email-templates', [EmailTemplatesController::class, 'show'])->name('show-email-templates');
});
