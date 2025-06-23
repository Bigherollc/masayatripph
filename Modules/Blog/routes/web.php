<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\CategoryController;
use Modules\Blog\Http\Controllers\PostController;
use Modules\Blog\Http\Controllers\Public;
use Modules\Blog\Http\Controllers\TagController;
use Modules\Blog\Http\Controllers\ToggleFeaturedController;

Route::middleware('auth')->group(function () {
    Route::prefix('blog')->name('blog.')->group(function () {
        Route::resource('posts', PostController::class)
            ->except('show')
            ->names('posts');

        Route::resource('categories', CategoryController::class)
            ->except('show')
            ->names('categories');

        Route::resource('tags', TagController::class)
            ->except('show')
            ->names('tags');

        Route::patch('posts/{post}/featured', ToggleFeaturedController::class)->name('posts.featured');

        Route::withoutMiddleware('auth')->group(function () {
            Route::get('/', [Public\PostController::class, 'index'])->name('index');

            Route::get('{post:slug}', [Public\PostController::class,'show'])->name('show');

            Route::get('categories/{category:slug}', Public\CategoryController::class)->name('categories.show');

            Route::get('tags/{tag:slug}', Public\TagController::class)->name('tags.show');
        });
    });
});
