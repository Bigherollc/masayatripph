<?php

namespace App\Providers;

use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\ServiceProvider;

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
        $this->overideDefaultMailConfig();
    }

    public function overideDefaultMailConfig()
    {
        $mailSettings = GeneralSetting::where('category', 'email-setting')->first();
        if ($mailSettings) {
            Config::set('mail.mailers.smtp.host', $mailSettings->payload['mail_host'] ?? env('MAIL_HOST'));
            Config::set('mail.mailers.smtp.port', $mailSettings->payload['mail_port'] ?? env('MAIL_PORT'));
            Config::set('mail.mailers.smtp.username', $mailSettings->payload['mail_username'] ?? env('MAIL_USERNAME'));
            Config::set(
                'mail.mailers.smtp.password',
                isset($mailSettings->payload['mail_password'])
                ? Crypt::decryptString($mailSettings->payload['mail_password'])
                : env('MAIL_PASSWORD')
            );
            Config::set('mail.mailers.smtp.encryption', $mailSettings->payload['mail_encryption'] ?? env('MAIL_ENCRYPTION'));
            Config::set('mail.from.address', $mailSettings->payload['mail_from_address'] ?? env('MAIL_FROM_ADDRESS'));
            Config::set('mail.from.name', $mailSettings->payload['mail_from_name'] ?? env('MAIL_FROM_NAME'));
        }

    }
}
