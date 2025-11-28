<?php

namespace Modules\EmailTemplates\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Modules\EmailTemplates\Events\DiningBooking;
use Modules\EmailTemplates\Events\HotelBooking;
use Modules\EmailTemplates\Events\RequestResetPassword;
use Modules\EmailTemplates\Events\TourBooking;
use Modules\EmailTemplates\Events\UserRegistered;
use Modules\EmailTemplates\Listeners\SendDiningEmail;
use Modules\EmailTemplates\Listeners\SendHotelEmail;
use Modules\EmailTemplates\Listeners\SendResetPasswordEmail;
use Modules\EmailTemplates\Listeners\SendTourEmail;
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
        DiningBooking::class => [
            SendDiningEmail::class,
        ],
        HotelBooking::class => [
            SendHotelEmail::class,
        ],
        TourBooking::class => [
            SendTourEmail::class,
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
