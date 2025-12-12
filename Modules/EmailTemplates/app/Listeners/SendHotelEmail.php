<?php

namespace Modules\EmailTemplates\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;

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
        try {
            // Prepare comprehensive hotel data
            //  $hotelDetail = $transactionDeal->transactionHotelDetail->first();
            //     $hotel = $hotelDetail->room->roomType->hotel ?? null;
            //     $roomType = $hotelDetail->room->roomType ?? null;
            //     if ($hotel) {
            //         // Get guest information
            //         $guestInformation = $transactiondata->guestInformation->first();

            //         // Prepare dates
            //         $dates = [];
            //         $dates[] = $hotelDetail->checkIn;
            //         $stayDate = date('F j, Y', strtotime($hotelDetail->checkIn)) . ' to ' .
            //                     date('F j, Y', strtotime($hotelDetail->checkOut));

            //         $count = $hotelDetail->count;

            //         $location = $hotel->address . ' ' . $hotel->city . ', ' . $hotel->country;

            //         // Cancellation info (using default values for now)
            //         $cancellationFee = 0;
            //         $cancellationCost = 0;
            //         $policy = 'No Cancellation Policy';
            //         $cancelUntil = date('F j, Y', strtotime($hotelDetail->checkIn));

            //         // Prepare email data with correct mappings for hotel template
            //         $emailData = [
            //             // Guest / customer
            //             'first_name' => $guestInformation ? $guestInformation->firstName : $transactiondata->user->firstName,
            //             'last_name' => $guestInformation ? $guestInformation->lastName : $transactiondata->user->lastName,
            //             'customer_name' => $guestInformation ? ($guestInformation->firstName . ' ' . $guestInformation->lastName) : 
            //                               ($transactiondata->user->firstName . ' ' . $transactiondata->user->lastName),
            //             'customer_email' => $guestInformation ? $guestInformation->email : $transactiondata->user->email,
            //             'customer_phone' => $guestInformation ? $guestInformation->mobileNo : $transactiondata->user->mobileNumber,

            //             // Hotel & room
            //             'hotel_name' => trim($hotel->hotelName),
            //             'hotel_address' => $location,
            //             'hotel_phone' => $hotel->contactNumber,
            //             'hotel_email' => $hotel->email,
            //             'room_type' => $roomType->type,
            //             'inclusions' => '',

            //             // Booking / stay info
            //             'booking_number' => $transactiondata->transactionNumber,
            //             'transaction_id' => $transactiondata->transactionNumber,
            //             'transaction_number' => $transactiondata->transactionNumber,
            //             'check_in_date' => date('D, F j, Y', strtotime($hotelDetail->checkIn)),
            //             'check_out_date' => date('D, F j, Y', strtotime($hotelDetail->checkOut)),
            //             'check_in_time' => date('g:i A', strtotime($hotel->hotelCheckIn)),
            //             'check_out_time' => date('g:i A', strtotime($hotel->hotelCheckOut)),
            //             'reservation_summary' => count($dates) . ' night(s), ' . $count . ' room(s)',

            //             // Payment
            //             'currency' => $transactiondata->currency,
            //             'amount_paid' => number_format($transactiondata->amountPaid, 2),
            //             'payment_method' => $transactiondata->paymentMethod,
            //             'payment_reference_no' => $transactiondata->paymentReferenceNo ?? '',

            //             // Cancellation
            //             'cancellation_fee' => $cancellationFee,
            //             'cancellation_cost' => $cancellationCost,
            //             'cancellation_policy' => $policy,
            //             'cancel_until' => $cancelUntil,
            //             'cancellation_link' => env('APP_URL') . '/bookingDetail/' . Crypt::encryptString($transactiondata->id),

            //             // Other
            //             'special_request' => $transactiondata->specialRequest,
            //         ];

            //         // Send hotel confirmation email
            //         try {
            //             Mail::to($transactiondata->user->email)->send(
            //                 new DynamicEmail('hotel-confirmation', $emailData, $transactiondata->user)
            //             );
            //         } catch (\Exception $e) {
            //             \Log::error('Error sending hotel confirmation email: ' . $e->getMessage());
            //         }

            //         // Dispatch HotelBooking event instead of sending email directly
            //         event(new HotelBooking($transactiondata->user, $transactiondata, $hotel));
            //     }

            $checkIn = \Carbon\Carbon::parse($event->transactionDetails->checkIn)->timezone(config('app.timezone'));
            $checkOut = \Carbon\Carbon::parse($event->transactionDetails->checkOut)->timezone(config('app.timezone'));
            $nights = max(1, $checkIn->diffInDays($checkOut));

            $emailData = [
                // Basic transaction info
                'transaction_number' => $event->transaction->transactionNumber ?? '',
                'transaction_id' => $event->transaction->transactionNumber ?? '',
                'booking_confirmation_number' => $event->transaction->transactionNumber ?? '',

                // Customer info
                'first_name' => $event->user->firstName ?? '',
                'last_name' => $event->user->lastName ?? '',
                'customer_name' => ($event->user->firstName ?? '') . ' ' . ($event->user->lastName ?? ''),
                'customer_email' => $event->user->email ?? '',

                // Hotel specific info
                'hotel_name' => $event->hotel->hotelName ?? $event->hotel['hotelName'] ?? 'N/A',
                'hotel_address' => ($event->hotel->address ?? $event->hotel['address'] ?? '') . ' ' .
                    ($event->hotel->city ?? $event->hotel['city'] ?? '') . ', ' .
                    ($event->hotel->country ?? $event->hotel['country'] ?? ''),
                'check_in_date' => date('D, F j, Y', strtotime($event->transactionDetails->checkIn ?? '')),
                'check_out_date' => date('D, F j, Y', strtotime($event->transactionDetails->checkOut ?? '')),
                'number_of_nights' => $nights . ' night' . ($nights > 1 ? 's' : ''),
                'room_type' => $event->transactionDetails->bedConfiguration ?? '',
                'number_of_guests' => $event->transaction->count ?? 1,

                // Payment info
                'amount_paid' => number_format($event->transaction->amountPaid ?? 0, 2),
                'total_amount_paid' => number_format($event->transaction->amountPaid ?? 0, 2),
                'currency_code' => $event->transaction->currency ?? 'PHP',
                'currency' => $event->transaction->currency ?? 'PHP',
                'payment_method' => $event->transaction->paymentMethod ?? 'N/A',
                'payment_reference_no' => $event->transaction->paymentReferenceNo ?? '',

                // Cancellation info
                'cancellation_policy_url' => env('APP_URL') . '/bookingDetail/' . Crypt::encryptString($event->transaction->id ?? ''),

                // Booking date
                'booking_date' => date('F j, Y'),

                // Contact info
                'hotel_email' => $event->hotel->email ?? $event->hotel['email'] ?? '',
                'hotel_confirmation_code' => $event->transaction->transactionNumber ?? '',

                // Map to template variables
                'transactionNumber' => $event->transaction->transactionNumber ?? '',
                'firstName' => $event->user->firstName ?? '',
                'lastName' => $event->user->lastName ?? '',
                'hotelName' => $event->hotel->hotelName ?? $event->hotel['hotelName'] ?? 'N/A',
                'checkInDate' => date('D, F j, Y', strtotime($event->transactionDetails->checkIn ?? '')),
                'checkOutDate' => date('D, F j, Y', strtotime($event->transactionDetails->checkOut ?? '')),
                'numberOfNights' => $nights . ' night' . ($nights > 1 ? 's' : ''),
                'roomType' => $event->transactionDetails->bedConfiguration ?? '',
                'numberOfGuests' => $event->transaction->count ?? 1,
                'amountPaid' => number_format($event->transaction->amountPaid ?? 0, 2),
                'currency' => $event->transaction->currency ?? 'PHP',
                'paymentMethod' => $event->transaction->paymentMethod ?? 'N/A',
                'hotelConfirmationCode' => $event->transaction->transactionNumber ?? '',
                'bookingDate' => date('F j, Y'),
            ];

            // Send email to hotel if email exists
            // if (isset($event->hotel->email) && !empty($event->hotel->email)) {
            //     Mail::to($event->hotel->email)->send(new DynamicEmail("hotel-confirmation", $emailData, $event->user));
            // } elseif (isset($event->hotel['email']) && !empty($event->hotel['email'])) {
            //     Mail::to($event->hotel['email'])->send(new DynamicEmail("hotel-confirmation", $emailData, $event->user));
            // }

            Mail::to('masayalibrary@gmail.com')->send(new DynamicEmail("hotel-confirmation", $emailData, $event->user));

            // Send email to customer
            Mail::to($event->user->email)->send(new DynamicEmail("hotel-confirmation", $emailData, $event->user));

            \Log::info('Sending hotel confirmation email:', ['data' => $emailData, 'email' => $event->user->email]);
        } catch (\Exception $e) {
            \Log::error('Error sending hotel confirmation email:', ['error' => $e->getMessage(), 'email' => $event->user->email]);
        }
    }
}
