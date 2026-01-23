<?php

namespace Modules\EmailTemplates\Listeners;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Modules\EmailTemplates\Emails\DynamicEmail;

class SendResetPasswordEmail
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
    public function handle($event): void
    {
        $user = User::where("email", $event->email)->first();
        $brokerName = 'users';
        $broker = Password::broker($brokerName);

        if (! $user) {
            $user = \Modules\Admin\Models\Employee::where("email", $event->email)->first();
            if ($user) {
                $brokerName = 'admins';
                $broker = Password::broker($brokerName);
            }
        }

        if (! $user) {
            \Log::info('Password reset failed: User not found', ['email' => $event->email]);
            return; // Exit the function if the user is not found
        }

        $token = $broker->createToken($user);

        $brokerName = $broker->getName();
        $data = [
            "website_name"        => env('APP_NAME'),
            "first_name"          => $user->firstName ?? $user->first_name,
            "client_name"         => $user->firstName ?? $user->first_name,
            "reset_password_link" => route('password.reset', ['token' => $token]),
            "request_date_time"   => Carbon::now()->format('m/d/Y h:i A'),
            "expiration_time"     => config("auth.passwords.$brokerName.expire") . " minutes",
            "support_email"       => env('SUPPORT_EMAIL'),
        ];

        try {
            Mail::to($event->email)->send(new DynamicEmail("password-reset-email", $data, $user));
            \Log::info('Sending password reset email:', ['data' => $data, 'email' => $event->email]);
        } catch (\Exception $e) {
            \Log::info('Something went wrong:', ['error' => $e->getMessage(), 'data' => $data, 'email' => $event->email]);
        }
    }
}
