<?php

namespace Modules\EmailTemplates\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;
use Illuminate\Support\Facades\Log;

class SendTourEmail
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
        try {
            // Get the transaction data
            $transaction = $event->transaction;
            
            // Load tour details if not already loaded
            $transactionDeal = $transaction->transactionDeal->first();
            $tourDetail = null;
            $voucher = null;
            
            if ($transactionDeal && $transactionDeal->transactionTravelPackageDetail) {
                $tourDetail = $transactionDeal->transactionTravelPackageDetail->first();
                if ($tourDetail && $tourDetail->travelPackage) {
                    $voucher = $tourDetail->travelPackage->voucher;
                }
            }

            // Prepare comprehensive tour data
            $emailData = [
                // Basic transaction info
                'transaction_number' => $transaction->transactionNumber ?? '',
                'transaction_id' => $transaction->transactionNumber ?? '',
                'booking_confirmation_number' => $transaction->transactionNumber ?? '',
                
                // Customer info
                'first_name' => $event->user->firstName ?? '',
                'last_name' => $event->user->lastName ?? '',
                'customer_name' => ($event->user->firstName ?? '') . ' ' . ($event->user->lastName ?? ''),
                'customer_email' => $event->user->email ?? '',
                
                // Tour specific info
                'tour_name' => $voucher->voucherName ?? 'N/A',
                'tour_date' => $tourDetail->desiredDate ?? date('F j, Y'),
                'pax' => $tourDetail->pax ?? 1,
                
                // Payment info
                'amount_paid' => number_format($transaction->amountPaid ?? 0, 2),
                'total_amount_paid' => number_format($transaction->amountPaid ?? 0, 2),
                'currency_code' => $transaction->currency ?? 'PHP',
                'currency' => $transaction->currency ?? 'PHP',
                'payment_method' => $transaction->paymentMethod ?? 'N/A',
                'payment_reference_no' => $transaction->paymentReferenceNo ?? '',
                
                // Booking date
                'booking_date' => date('F j, Y'),
                
                // Map to template variables
                'transactionNumber' => $transaction->transactionNumber ?? '',
                'firstName' => $event->user->firstName ?? '',
                'lastName' => $event->user->lastName ?? '',
                'tourName' => $voucher->voucherName ?? 'N/A',
                'tourDate' => $tourDetail->desiredDate ?? date('F j, Y'),
                'amountPaid' => number_format($transaction->amountPaid ?? 0, 2),
                'currency' => $transaction->currency ?? 'PHP',
                'paymentMethod' => $transaction->paymentMethod ?? 'N/A',
                'bookingDate' => date('F j, Y'),
            ];

            Mail::to($event->user->email)->send(new DynamicEmail("tour-confirmation", $emailData, $event->user));
            \Log::info('Sending tour confirmation email:', ['data' => $emailData, 'email' => $event->user->email]);
        } catch (\Exception $e) {
            \Log::error('Error sending tour confirmation email:', ['error' => $e->getMessage(), 'email' => $event->user->email]);
        }
    }
}