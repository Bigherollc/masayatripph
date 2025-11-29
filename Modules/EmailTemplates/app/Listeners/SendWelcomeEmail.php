<?php

namespace Modules\EmailTemplates\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;
use Modules\EmailTemplates\Events\UserRegistered;

class SendWelcomeEmail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
        $data = [
            "first_name" => $event->user->firstName,
            "client_name" => $event->user->firstName,
            "website_url" => url('/'),
        ];

        try {
            $email = $event->test_email ?? $event->user->email;

            Mail::to($email)->send(new DynamicEmail("welcome-email", $data, $event->user));
            \Log::info('Sending email:', ['data' => $data, 'email' => $email]);
        } catch (\Exception $e) {
            \Log::info('Something went wrong:', ['error' => $e, 'data' => $data, 'email' => $email]);
        }
    }
}
