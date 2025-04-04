<?php

namespace Modules\EmailTemplates\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;

class SendHotelEmail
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
        $data = [
            'transactionNumber' => $event?->transaction?->transactionNumber,
        ];
        try {
            if(isset($event->hotel->email)) {
                Mail::to($event->hotel->email)->send(new DynamicEmail("hotel-confirmation", $data, $event->user));
            } else {
                Mail::to($event->hotel['email'])->send(new DynamicEmail("hotel-confirmation", $data, $event->user));
            }
            Mail::to($event->user->email)->send(new DynamicEmail("hotel-confirmation", $data, $event->user));
            \Log::info('Sending email:', ['data' => $data, 'email' => $event->user->email]);
        } catch (\Exception $e) {
            \Log::info('Something went wrong:', ['error' => $e->getMessage(), 'data' => $data, 'email' => $event->user->email]);
        }
    }
}
