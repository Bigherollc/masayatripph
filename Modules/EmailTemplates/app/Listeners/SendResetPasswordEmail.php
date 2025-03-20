<?php

namespace Modules\EmailTemplates\Listeners;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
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

        if (!$user) {
            \Log::info('Password reset failed: User not found', ['email' => $event->email]);
            return; // Exit the function if the user is not found
        }

        $token = Password::broker()->createToken($user);
        $data = [
            "user_name" => $user->firstName,
            "reset_password_link" => route('password.reset', ['token' => $token]),
            "request_date_time" => Carbon::now()->format('m/d/Y h:i A'),
        ];

        try {
            Mail::to($event->email)->send(new DynamicEmail("password-reset-email", $data, $user));
            \Log::info('Sending email:', ['data' => $data, 'email' => $event->email]);
        } catch (\Exception $e) {
            \Log::info('Something went wrong:', ['error' => $e->getMessage(), 'data' => $data, 'email' => $event->email]);
        }
    }
}
