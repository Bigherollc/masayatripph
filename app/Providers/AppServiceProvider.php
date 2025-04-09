<?php

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use App\Events\MessageSent;
use App\Listeners\SendMessageResponse;
use Illuminate\Support\Facades\Event;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if($this->app->environment('production') || $this->app->environment('staging')) {
            \URL::forceScheme('https');
        }
        Request::macro('hasValidSignature', function ($absolute = true) {
            $allowedPaths = ['livewire/upload-file', 'livewire/preview-file'];

            if (in_array(request()->path(), $allowedPaths)) {
                return true;
            }

            return URL::hasValidSignature($this, $absolute);
        });

        Paginator::useBootstrap();
    }

    public function overideDefaultMailConfig()
    {
        //
    }
}
