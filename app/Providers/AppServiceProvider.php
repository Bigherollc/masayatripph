<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Modules\GeneralSetting\Models\SocialLogin;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || $this->app->environment('staging')) {
            \URL::forceScheme('https');
        }

        Request::macro('hasValidSignature', function ($absolute = true) {
            $allowedPaths = ['livewire/upload-file', 'livewire/preview-file'];

            if (in_array(request()->path(), $allowedPaths)) {
                return true;
            }

            return URL::hasValidSignature($this, $absolute);
        });

        // Check if the social_logins table exists before trying to access it
        if (Schema::hasTable('social_logins')) {
            $googleLogin = SocialLogin::where('provider', 'google')->first();

            if ($googleLogin) {
                Config::set('services.google', [
                    'client_id' => $googleLogin->client_id,
                    'client_secret' => $googleLogin->client_secret,
                    'redirect' => $googleLogin->redirect_url,
                ]);
            }
        }
        Paginator::useBootstrap();
    }

    public function overideDefaultMailConfig()
    {
        //
    }
}
