<?php

namespace App\Services;

use App\Mail\Hotel\CustomerConfirmation;
use App\Mail\Hotel\HotelConfirmation;
use App\Models\CancellationPolicy;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BookingService
{
        public static function make(){

        }

        public static function sendMail($id){

            try {
                info('Start transaction');

                DB::beginTransaction();

                // save transaction
                $paid = TransactionStatus::paid();
                $transaction = Transaction::with('user')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($id);

                // check if transaction has been paid - using this to validate that action has been made (nagdodoble kasi if the customer click redirect payment from paymaya)

                // only if transaction has no existing transaction number
                $transactionNumber = $transaction->transactionNumber;

                // update room availability count
                $dates = [];
                foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
                    $roomType = $transactionHotelDetail['room']['roomType']['type'];
                    array_push($dates, $transactionHotelDetail['room']['date']);

                    $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                    $remainingAvailability = $room->availability - $transactionHotelDetail['count'];

                    Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                        ->update(['availability' => $remainingAvailability]);

                    $checkIn = $transactionHotelDetail['checkIn'];
                    $checkOut = $transactionHotelDetail['checkOut'];
                    $count = $transactionHotelDetail['count'];
                    $hotelName = $transactionHotelDetail['hotel']['hotelName'];
                    $hotelNo = $transactionHotelDetail['hotel']['contactNumber'];
                    $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
                    $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
                    $location = $transactionHotelDetail['hotel']['address'].' '.$transactionHotelDetail['hotel']['city'].', '.$transactionHotelDetail['hotel']['country'];
                    $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
                }

                if ($cancellation) {
                    $daysToCancel = $cancellation->daysToCancel;
                    $cancellationFee = $cancellation->cancellationFee;
                    $policy = $cancellation->policy;

                    if ($cancellation->cancellationFee > 0) {
                        $cancellationCost = $transaction->amountPaid * ($cancellationFee / 100);
                    } else {
                        $cancellationCost = 0;
                    }
                } else {
                    $daysToCancel = 0;
                    $cancellationFee = 0;
                    $cancellationCost = 0;
                    $policy = 'No Cancellation Policy';
                }
                $cancelUntil = date('F j, Y', strtotime('-'.$daysToCancel.'days '.$checkIn));

                $transaction->transactionStatusId = $paid;
                $transaction->orderDate = now();
                $transaction->paymentReferenceNo = Str::uuid();
                $transaction->save();

                if (count($dates) > 1) {
                    $stayDate = date('F j, Y', strtotime($dates[0])).' to '.date('F j, Y', strtotime($dates[count($dates) - 1]));
                } else {
                    $stayDate = date('F j, Y', strtotime($dates[0]));
                }

                $guestInformation = $transaction['guestInformation'][0];
                $hotelEmail = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['email'];
                $customerEmail = $transaction['user']['email'];
                $details = [
                    'subject' => '[TEST BOOKING ONLY] Masaya Trip: Confirmed Booking - '.$transactionNumber,
                    'firstName' => $guestInformation['firstName'],
                    'lastName' => $guestInformation['lastName'],
                    'email' => $guestInformation['email'],
                    'mobileNo' => $guestInformation['mobileNo'],
                    'roomType' => $roomType,
                    'hotelName' => $hotelName,
                    'hotelNo' => $hotelNo,
                    'hotelEmail' => $hotelEmail,
                    'user' => $transaction['user']['firstName'].' '.$transaction['user']['lastName'],
                    'dates' => $stayDate,
                    'transactionNumber' => $transactionNumber,
                    'cancelUntil' => $cancelUntil,
                    'checkIn' => date('D, F j, Y', strtotime($checkIn)),
                    'checkOut' => date('D, F j, Y', strtotime($checkOut)),
                    'checkInTime' => date('g:i A', strtotime($hotelCheckIn)),
                    'checkOutTime' => date('g:i A', strtotime($hotelCheckOut)),
                    'reservation' => count($dates).' night(s), '.$count.' room(s)',
                    'ratePlan' => $room['ratePlan']['inclusion'],
                    'location' => $location,
                    'amountPaid' => $transaction->currency.' '.number_format($transaction->amountPaid),
                    'referenceNo' => $transaction->paymentReferenceNo,
                    'paymentMethod' => $transaction->paymentMethod,
                    'cancellationFee' => $cancellationFee,
                    'currency' => $transaction->currency,
                    'cancellationCost' => $cancellationCost,
                    'policy' => $policy,
                    'cancellationLink' => env('APP_URL').'/bookingDetail/'.Crypt::encryptString($id),
                    'specialRequest' => $transaction->specialRequest,
                ];

                // from admin

                Mail::to($hotelEmail)->send(new HotelConfirmation($details));
                Mail::to([$customerEmail, $guestInformation['email']])->send(new CustomerConfirmation($details));

                TransactionActionHistory::create([
                    'transactionId' => $transaction->id,
                    'userId' => Auth::id(),
                    'action' => 'Confirmed Hotel Booking',
                    'description' => $transaction->transactionNumber.' booking has been confirmed.',
                ]);

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                info('Mail Sent Error');
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }

        public static function generateReceipt(){
            return PDFGeneratorService::generateFromView(
                'pdf.receipt.booking',
                [],'booking.pdf');
        }
}
