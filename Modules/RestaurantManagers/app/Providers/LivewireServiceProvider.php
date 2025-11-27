<?php

namespace Modules\RestaurantManagers\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class LivewireServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        //
    }

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        // Register Livewire components
        Livewire::component('restaurant-managers::admin.restaurant-managers-crud', 
            \Modules\RestaurantManagers\Livewire\Admin\RestaurantManagersCrud::class);
            
        Livewire::component('restaurant-managers::admin.restaurant-personnel-manager', 
            \Modules\RestaurantManagers\Livewire\Admin\RestaurantPersonnelManager::class);
    }
}
