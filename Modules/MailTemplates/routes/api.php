<?php

use Illuminate\Support\Facades\Route;
use Modules\MailTemplates\Http\Controllers\MailTemplatesController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('mailtemplates', MailTemplatesController::class)->names('mailtemplates');
});
