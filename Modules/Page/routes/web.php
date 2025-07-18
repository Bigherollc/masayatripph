<?php

use Illuminate\Support\Facades\Route;
use Modules\Page\Http\Controllers\PageController;
use Modules\Page\Http\Controllers\TemplateController;
use Modules\Page\Http\Controllers\SystemController;
use Modules\Page\Http\Controllers\FormulaController;
use Modules\Page\Http\Controllers\ActiveController;
use Modules\Page\Http\Controllers\ConceptController;
use Modules\Page\Http\Controllers\ResourceController;
use Modules\Page\Http\Controllers\SampleRequestController;
use Modules\Page\Http\Controllers\ContactUsController;
use App\Http\Controllers\SampleCartController;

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
    Route::resource('pages', PageController::class)->names('pages');

    Route::prefix('page')->name('page.')->group(function () {

    });
    Route::prefix('list')->name('list.')->group(function () {
        Route::get('formula', [FormulaController::class,'list'])->name('formula');
    });
    Route::prefix('list')->name('list.')->group(function () {
        Route::get('system', [SystemController::class,'list'])->name('formula');
    });
    Route::resource('systems', SystemController::class)->names('systems');
    Route::resource('formulas', FormulaController::class)->names('formulas');
    Route::resource('actives', ActiveController::class)->names('actives');
    Route::resource('concepts', ConceptController::class)->names('concepts');
    Route::resource('resources', ResourceController::class)->names('resources');
    Route::resource('samples-selected', SampleRequestController::class)->names('samples-selected');
    Route::resource('templates', TemplateController::class)->names('templates');

    Route::get('formula/{slug}', [FormulaController::class,'show'])->name('show-formula');
    Route::get('register', [PageController::class,'requestAccess'])->name('register');
    Route::get('login', [PageController::class,'login'])->name('login');
    Route::get('contact-us', [ContactUsController::class,'index'])->name('contact-us');
    Route::post('contact-us/store', [\Modules\ContactUs\Http\Controllers\ContactUsController::class,'store'])->name('contact-us.store');

    Route::get('sample-request-data',[SampleRequestController::class,'getPageData'])->name('sample-request-data');
    Route::resource('sample-cart',SampleCartController::class)->names('sample-cart');
});
