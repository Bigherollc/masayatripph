<?php

use Illuminate\Support\Facades\Route;
use Modules\MailTemplates\Http\Controllers\MailablesPreviewController;
use Modules\MailTemplates\Http\Controllers\MailTemplatesController;
use Modules\MailTemplates\Http\Controllers\TemplatesController;

// 
    // Route::resource('mailtemplates', MailTemplatesController::class)->names('mailtemplates');
// });

Route::group(['middleware' => 'auth:admin'], function () {
    Route::group(['prefix' => 'mailtemplates'], function () {
        Route::get('/', [MailTemplatesController::class,'toMailablesList']);

        Route::group(['prefix' => 'templates'], function () {
            Route::get('/', [TemplatesController::class,'index'])->name('templateList');
            Route::get('new', [TemplatesController::class,'select'])->name('selectNewTemplate');
            Route::get('new/{type}/{name}/{skeleton}', [TemplatesController::class,'new'])->name('newTemplate');
            Route::get('edit/{templatename}', [TemplatesController::class,'view'])->name('viewTemplate');
            Route::post('new', [TemplatesController::class,'create'])->name('createNewTemplate');
            Route::post('delete', [TemplatesController::class,'delete'])->name('deleteTemplate');
            Route::post('update', [TemplatesController::class,'update'])->name('updateTemplate');
            Route::post('preview', [TemplatesController::class,'previewTemplateMarkdownView'])->name('previewTemplateMarkdownView');
        });

        Route::group(['prefix' => 'mailables'], function () {
            Route::get('/', [MailTemplatesController::class,'index'])->name('mailableList');
            Route::get('view/{name}', [MailTemplatesController::class,'viewMailable'])->name('viewMailable');
            Route::get('edit/template/{name}', [MailTemplatesController::class,'editMailable'])->name('editMailable');
            Route::post('parse/template', [MailTemplatesController::class,'parseTemplate'])->name('parseTemplate');

            // Route::get('new', [MailTemplatesController::class,'createMailable'])->name('createMailable');
            Route::post('new', [MailTemplatesController::class,'generateMailable'])->name('generateMailable');
            Route::post('delete', [MailTemplatesController::class,'delete'])->name('deleteMailable');

            Route::group(['prefix' => 'preview'], function () {
                Route::post('template', [MailablesPreviewController::class,'markdownView'])->name('previewMarkdownView');
                Route::get('template/previewerror', [MailablesPreviewController::class,'previewError'])->name('templatePreviewError');
                Route::get('{name}', [MailablesPreviewController::class,'mailable'])->name('previewMailable');
            });

            Route::post('send-test', [MailTemplatesController::class,'sendTest'])->name('sendTestMail');
        });
    });
});
