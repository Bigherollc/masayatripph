<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Modules\GeneralSetting\Models\SocialLogin;
use Illuminate\Support\Facades\Response;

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

        // Register custom Blade directive for auto-translation
        \Blade::directive('autotrans', function ($expression) {
            return "<?php echo \App\Helpers\AutoTranslationHelper::translateImmediate($expression, app()->getLocale()); ?>";
        });

        \Blade::directive('autotransCity', function ($expression) {
            return "<?php echo \App\Helpers\AutoTranslationHelper::translateImmediate($expression, app()->getLocale(), 'city'); ?>";
        });

        \Blade::directive('autotransCountry', function ($expression) {
            return "<?php echo \App\Helpers\AutoTranslationHelper::translateImmediate($expression, app()->getLocale(), 'country'); ?>";
        });

        \Blade::directive('autotransHotel', function ($expression) {
            return "<?php echo \App\Helpers\AutoTranslationHelper::translateImmediate($expression, app()->getLocale(), 'hotel'); ?>";
        });

        View::composer('*', function ($view) {
            $birthdayNotification = session('birthday_notification', false);
            $birthdayNotificationMessage = session('birthday_notification_message', '');
            $view->with('showBirthdayNotification', $birthdayNotification);
            $view->with('birthdayNotification', $birthdayNotificationMessage);
        });

        /**
         * ✅ Global Cache-Control header for all responses
         * Works for Laravel 10+ (including views, JSON, etc.)
        */
        Response::macro('withCacheHeaders', function ($content = '', $status = 200, array $headers = []) {
            $response = response($content, $status, $headers);

            $request = request();

            if (!Auth::check() && !$request->is('admin/*') && !$request->is('api/*')) {
                $response->header('Cache-Control', 'public, max-age=3600, s-maxage=3600');
            } else {
                $response->header('Cache-Control', 'no-store, no-cache, must-revalidate');
            }

            return $response;
        });

        // Automatically apply to all view responses
        app('router')->matched(function ($routeMatched) {
            app()->afterResolving('router', function ($router) {
                $router->after(function ($request, $response) {
                    if (method_exists($response, 'headers')) {
                        if (!Auth::check() && !$request->is('admin/*') && !$request->is('api/*')) {
                            $response->headers->set('Cache-Control', 'public, max-age=3600, s-maxage=3600');
                        } else {
                            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');
                        }
                    }
                });
            });
        });

    }

    public function overideDefaultMailConfig()
    {
        //
    }
}
