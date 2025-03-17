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

Route::group([], function () {
    Route::resource('email-templates', EmailTemplatesController::class)->names('email-templates');
});
