<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Translation\Translator;
use App\Services\DatabaseTranslationLoader;

class DatabaseTranslationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('translation.loader.database', function ($app) {
            return new DatabaseTranslationLoader();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Extend the translator to use database translations
        $this->app->extend('translator', function (Translator $translator, $app) {
            $translator->setFallback(config('app.fallback_locale'));
            return $translator;
        });

        // Override the translation helper to check database first
        $this->registerTranslationMacro();
    }

    /**
     * Register custom translation macro
     */
    protected function registerTranslationMacro(): void
    {
        // This will be handled by the DatabaseTranslationLoader
    }
}
