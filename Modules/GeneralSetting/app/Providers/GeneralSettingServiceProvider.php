<?php

namespace Modules\GeneralSetting\Providers;

use App\Models\GeneralSetting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

use Modules\GeneralSetting\Livewire\BrevoSetting;

use Modules\GeneralSetting\Console\ResetEmailConfig;

use Modules\GeneralSetting\Livewire\EmailSetting;
use Modules\GeneralSetting\Livewire\FooterSetting;
use Modules\GeneralSetting\Livewire\MailChimpSetting;
use Modules\GeneralSetting\Livewire\SocialLoginSetting;
use Modules\StorageSetting\Models\StorageSetting;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Spatie\Newsletter\Facades\Newsletter;

class GeneralSettingServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'GeneralSetting';

    protected string $nameLower = 'generalsetting';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        $this->registerLivewireComponent();
        $this->updateEmailSetting();
        $this->updateMailChimpSetting();
        $this->registerStorageSetting();
    }

    public function registerLivewireComponent()
    {
        Livewire::component('generalsetting::email-setting', EmailSetting::class);
        Livewire::component('generalsetting::footer-setting', FooterSetting::class);
        Livewire::component('generalsetting::mail-chimp-setting', MailChimpSetting::class);
        Livewire::component('generalsetting::brevo-setting', BrevoSetting::class);
        Livewire::component('generalsetting::social-login-setting', SocialLoginSetting::class);
    }

    public function registerStorageSetting()
    {
        if (Schema::hasTable('storage_settings')) {
            $storageSetting = StorageSetting::where('active', true)->where('default', true)->first();
            if ($storageSetting) {
                // Handle local storage
                if ($storageSetting->driver === 'local' || $storageSetting->disk === 'public') {
                    Config::set('filesystems.disks.' . $storageSetting->disk, [
                        'driver' => 'local',
                        'root' => storage_path('app/public'),
                        'url' => env('APP_URL').'/storage',
                        'visibility' => 'public',
                    ]);
                } else {
                    // Handle cloud storage (S3, Wasabi, GCS, etc.)
                    Config::set('filesystems.disks.' . $storageSetting->disk, [
                        'driver' => $storageSetting->driver ?? 's3',
                        'key' => $storageSetting->key,
                        'secret' => $storageSetting->secret,
                        'region' => $storageSetting->region,
                        'bucket' => $storageSetting->bucket,
                        'endpoint' => $storageSetting->endpoint,
                    ]);
                }
            }
        }
    }

    public function updateEmailSetting()
    {
        if (Schema::hasTable('general_settings')) {
            $mailSettings = GeneralSetting::where('category', 'email_setting')->first();
            if ($mailSettings) {
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.host', $mailSettings->payload['mail_host'] ?? env('MAIL_HOST'));
                Config::set('mail.mailers.smtp.port', $mailSettings->payload['mail_port'] ?? env('MAIL_PORT'));
                Config::set('mail.mailers.smtp.username', $mailSettings->payload['mail_username'] ?? env('MAIL_USERNAME'));

                // Decrypt mail_password with error handling
                Config::set(
                    'mail.mailers.smtp.password',
                    isset($mailSettings->payload['mail_password'])
                        ? (function() use ($mailSettings) {
                        try {
                            return Crypt::decryptString($mailSettings->payload['mail_password']);
                        } catch (DecryptException $e) {
                            // Log the error and return the default value from env
                            Log::error('Mail password decryption failed: ' . $e->getMessage());
                            return env('MAIL_PASSWORD');
                        }
                    })()
                        : env('MAIL_PASSWORD')
                );

                Config::set('mail.mailers.smtp.encryption', $mailSettings->payload['mail_encryption'] ?? env('MAIL_ENCRYPTION'));
                Config::set('mail.from.address', $mailSettings->payload['mail_from_address'] ?? env('MAIL_FROM_ADDRESS'));
                Config::set('mail.from.name', $mailSettings->payload['mail_from_name'] ?? env('MAIL_FROM_NAME'));

                // **Reset the mailer so Laravel uses the updated config**
                // app()->forgetInstance('mail.manager');
                // app()->forgetInstance(\Illuminate\Mail\Mailer::class);
                // app()->bind('mail.manager', function ($app) {
                //     return new \Illuminate\Mail\MailManager($app);
                // });
            }
        }
    }

    public function updateMailChimpSetting()
    {
        if (Schema::hasTable('general_settings')) {

            $mailchimpSettings = GeneralSetting::where('category', 'mailchimp_setting')->first();

            if ($mailchimpSettings) {
                Config::set(
                    'newsletter.apiKey',
                    isset($mailchimpSettings->payload['mail_chimp_api_key'])
                    ? Crypt::decryptString($mailchimpSettings->payload['mail_chimp_api_key'])
                    : env('MAILCHIMP_API_KEY')
                );
                Config::set(
                    'newsletter.driver_arguments.api_key',
                    isset($mailchimpSettings->payload['mail_chimp_api_key'])
                    ? Crypt::decryptString($mailchimpSettings->payload['mail_chimp_api_key'])
                    : env('NEWSLETTER_API_KEY')
                );
                Config::set('newsletter.lists.subscribers.id', $mailchimpSettings->payload['mail_chimp_list_id'] ?? env('NEWSLETTER_LIST_ID'));

                // Rebind Newsletter config
                // app()->forgetInstance('newsletter');
                // app()->bind('newsletter', function ($app) {
                // });
            }
        }
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);

        $configPath = module_path('GeneralSetting') . '/config/config.php';

        if (file_exists($configPath)) {
            $this->mergeConfigFrom($configPath, 'GeneralSetting');
        } else {
            throw new \RuntimeException("GeneralSetting config file not found at: {$configPath}");
        }


    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        $this->commands([
            ResetEmailConfig::class,
        ]);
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
        $langPath = resource_path('lang/modules/' . $this->nameLower);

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
                    $relativePath = str_replace($configPath . DIRECTORY_SEPARATOR, '', $file->getPathname());
                    $configKey = $this->nameLower . '.' . str_replace([DIRECTORY_SEPARATOR, '.php'], ['.', ''], $relativePath);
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
        $viewPath = resource_path('views/modules/' . $this->nameLower);
        $sourcePath = module_path($this->name, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->nameLower . '-module-views']);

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
            if (is_dir($path . '/modules/' . $this->nameLower)) {
                $paths[] = $path . '/modules/' . $this->nameLower;
            }
        }

        return $paths;
    }
}
