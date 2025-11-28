<?php

namespace Modules\EmailTemplates\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;

class SendDiningEmail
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
            'transaction_number' => $event?->transaction?->transactionNumber,
            'booking_confirmation_number' => $event?->transaction?->transactionNumber,
            'firstName' => $event->user->firstName ?? '',
            'lastName' => $event->user->lastName ?? '',
            'amountPaid' => number_format($event->transaction->amountPaid ?? 0, 2),
            'currency' => $event->transaction->currency ?? 'PHP',
            'paymentMethod' => $event->transaction->paymentMethod ?? 'N/A',
            'bookingDate' => date('F j, Y'),

            'transaction_id'     => $event->transaction->transactionNumber,
            'specialRequests'   => $event->transaction->specialRequest ?? '',
            'restaurantName' => $event->emailData['restaurant_name'] ?? 'N/A',
            'amount_paid'         => $event->emailData['amount_paid'],   // was amount_paid
            'total_amount_paid' => $event->emailData['total_amount_paid'], // for 
            'currency_code'           => $event->emailData['currency_code'],
            'currency'           => $event->emailData['currency'],
            'payment_method'      => $event->emailData['payment_method'],
            'qr_code'            => $event->emailData['qr_code'],
            
            'voucher_id'         => $event->emailData['voucher_id'],
            'reservation_date'   => $event->emailData['reservation_date'], // was reservationDate
            'reservation_time'   => $event->emailData['reservation_time'],  // was reservationTime
        ];
        try {
            Mail::to($event->user->email)->send(new DynamicEmail("dining-confirmation", $data, $event->user));
            \Log::info('Sending email:', ['data' => $data, 'email' => $event->user->email]);
        } catch (\Exception $e) {
            \Log::info('Something went wrong:', ['error' => $e->getMessage(), 'data' => $data, 'email' => $event->user->email]);
        }
    }
}
