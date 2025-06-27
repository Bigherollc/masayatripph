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
        \URL::forceScheme('http');
        // if ($this->app->environment('production') || $this->app->environment('staging')) {
        //     \URL::forceScheme('http');
        // }

        Request::macro('hasValidSignature', function ($absolute = true) {
            $allowedPaths = ['livewire/upload-file', 'livewire/preview-file'];

            if (in_array(request()->path(), $allowedPaths)) {
                return true;
            }

            return URL::hasValidSignature($this, $absolute);
        });

        // Check if the social_logins table exists before trying to access it
        if (Schema::hasTable('social_logins')) {
            $socialLogins = SocialLogin::all();

            foreach ($socialLogins as $socialLogin) {
                Config::set("services.{$socialLogin->provider}", [
                    'client_id' => $socialLogin->client_id,
                    'client_secret' => $socialLogin->client_secret,
                    'redirect' => $socialLogin->redirect_url,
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
