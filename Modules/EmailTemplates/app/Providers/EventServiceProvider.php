<?php

namespace Modules\EmailTemplates\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\EmailTemplates\Events\RequestResetPassword;
use Modules\EmailTemplates\Events\UserRegistered;
use Modules\EmailTemplates\Listeners\SendResetPasswordEmail;
use Modules\EmailTemplates\Listeners\SendWelcomeEmail;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        UserRegistered::class => [
            SendWelcomeEmail::class,
        ],
        RequestResetPassword::class => [
            SendResetPasswordEmail::class,
        ],
    ];

    /**
     * Indicates if events should be discovered.
     *
     * @var bool
     */
    protected static $shouldDiscoverEvents = true;

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void
    {
        //
    }
}
