<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Modules\GeneralSetting\Models\SocialLogin;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {
        // Register the translation helper
        require_once app_path('Helpers/TranslationHelper.php');
    }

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
        
        // Register custom Blade directive for database translations
        \Blade::directive('trans_db', function ($expression) {
            return "<?php echo trans_db($expression); ?>";
        });
        
        // Register custom Blade directive for WebP asset URLs
        \Blade::directive('assetWebP', function ($expression) {
            return "<?php echo asset(webp_url($expression)); ?>";
        });

        View::composer('*', function ($view) {
            $birthdayNotification = session('birthday_notification', false);
            $birthdayNotificationMessage = session('birthday_notification_message', '');
            $view->with('showBirthdayNotification', $birthdayNotification);
            $view->with('birthdayNotification', $birthdayNotificationMessage);
        });

    }

    public function overideDefaultMailConfig()
    {
        //
    }
}
