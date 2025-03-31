<?php

namespace Modules\PaymentGateway\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Livewire\Livewire;
use Modules\PaymentGateway\Livewire\PaymentMethodList;
use Modules\PaymentGateways\Livewire\PaymentGateways;

class RouteServiceProvider extends ServiceProvider
{
    protected string $name = 'PaymentGateway';

    /**
     * Called before routes are registered.
     *
     * Register any model bindings or pattern based filters.
     */
    public function boot(): void
    {
        parent::boot();
        $this->registerLivewireComponent();

    }

    private function registerLivewireComponent()
    {
        Livewire::component('payment-gateway::payment-method-list', PaymentMethodList::class);
    }

    /**
     * Define the routes for the application.
     */
    public function map(): void
    {
        $this->mapApiRoutes();
        $this->mapWebRoutes();
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')->group(module_path($this->name, '/routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     */
    protected function mapApiRoutes(): void
    {
        Route::middleware('api')->prefix('api')->name('api.')->group(module_path($this->name, '/routes/api.php'));
    }
}
