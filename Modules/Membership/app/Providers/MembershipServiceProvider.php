<?php

namespace Modules\Membership\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\Membership\Livewire\Membership\FormMembershipPlan;
use Modules\Membership\Livewire\Membership\ListMembershipPlan;
use Modules\Membership\Livewire\MembershipFrontend\MemberProfile;
use Modules\Membership\Livewire\MembershipFrontend\MemberSignup;
use Modules\Membership\Livewire\MembershipPrivileges\FormMembershipPrivileges;
use Modules\Membership\Livewire\MembershipPrivileges\ListMembershipPrivileges;
use Modules\Membership\Livewire\MembershipProfile\FormMembershipPassword;
use Modules\Membership\Livewire\MembershipProfile\FormMembershipProfile;
use Modules\Membership\Livewire\MembershipProfile\ListMembershipBooking;
use Modules\Membership\Livewire\MembershipSetting\ListMembershipSetting;
use Modules\Membership\Livewire\MembershipUser\FormMembershipUser;
use Modules\Membership\Livewire\MembershipUser\ListMembershipUser;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class MembershipServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Membership';

    protected string $nameLower = 'membership';

    /**
     * Boot the application events.
     */
    public function boot(\Illuminate\Routing\Router $router): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        $this->registerLivewireComponent();
        $router->middlewareGroup('membership', [\Modules\Membership\Http\Middleware\CheckMemberShip::class]);
    }

    private function registerLivewireComponent()
    {
        Livewire::component('membership::list-membership-plan', ListMembershipPlan::class);
        Livewire::component('membership::form-membership-plan', FormMembershipPlan::class);

        Livewire::component('membership::list-membership-privileges', ListMembershipPrivileges::class);
        Livewire::component('membership::form-membership-privileges', FormMembershipPrivileges::class);

        Livewire::component('membership::list-membership-user', ListMembershipUser::class);
        Livewire::component('membership::form-membership-user', FormMembershipUser::class);

        Livewire::component('membership::list-membership-setting', ListMembershipSetting::class);

        Livewire::component('membership::membership-signup', MemberSignup::class);

        Livewire::component('membership::form-membership-profile', FormMembershipProfile::class);
        Livewire::component('membership::form-membership-password', FormMembershipPassword::class);
        Livewire::component('membership::list-membership-booking', ListMembershipBooking::class);
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        // $this->commands([]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->nameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->nameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->name, 'lang'), $this->nameLower);
            $this->loadJsonTranslationsFrom(module_path($this->name, 'lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $relativeConfigPath = config('modules.paths.generator.config.path');
        $configPath = module_path($this->name, $relativeConfigPath);

        if (is_dir($configPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($configPath));

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $relativePath = str_replace($configPath.DIRECTORY_SEPARATOR, '', $file->getPathname());
                    $configKey = $this->nameLower.'.'.str_replace([DIRECTORY_SEPARATOR, '.php'], ['.', ''], $relativePath);
                    $key = ($relativePath === 'config.php') ? $this->nameLower : $configKey;

                    $this->publishes([$file->getPathname() => config_path($relativePath)], 'config');
                    $this->mergeConfigFrom($file->getPathname(), $key);
                }
            }
        }
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->nameLower);
        $sourcePath = module_path($this->name, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->nameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->nameLower);

        $componentNamespace = $this->module_namespace($this->name, $this->app_path(config('modules.paths.generator.component-class.path')));
        Blade::componentNamespace($componentNamespace, $this->nameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->nameLower)) {
                $paths[] = $path.'/modules/'.$this->nameLower;
            }
        }

        return $paths;
    }
}
