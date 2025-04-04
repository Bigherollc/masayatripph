<?php

namespace Modules\Hotels\Services;

use App\Mail\Hotel\HotelCancellation;
use App\Services\MasayaPointService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionActionHistory;
use App\Models\CancellationPolicy;
use App\Models\GuestInformation;
use App\Models\Room;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Modules\Hotels\Emails\CustomerCancellation;
use Modules\Hotels\Emails\CustomerConfirmation;

class BookingService
{
    public function paid($transaction,$payment_reference_no,$payment_mode,$amount_paid = 0,$currency = 'PHP')
    {
        try {

            DB::beginTransaction();

            if($transaction->transactionNumber == null){
                $transaction->transactionNumber = $this->generateTransactionNo();
            }

            $dates = [];
            foreach($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail){


                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $remainingAvailability = $room->availability - $transactionHotelDetail['count'];

                // update room availability count
                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                    ->update(['availability' => $remainingAvailability]);

                $roomType = $transactionHotelDetail['room']['roomType']['type'];
                array_push($dates, $transactionHotelDetail['room']['date']);

                $checkIn = $transactionHotelDetail['checkIn'];
                $checkOut = $transactionHotelDetail['checkOut'];
                $count = $transactionHotelDetail['count'];
                $hotelName = $transactionHotelDetail['hotel']['hotelName'];
                $hotelNo = $transactionHotelDetail['hotel']['contactNumber'];
                $hotelEmail = $transactionHotelDetail['hotel']['email'];
                $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
                $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
                $location = $transactionHotelDetail['hotel']['address'].' '.$transactionHotelDetail['hotel']['city'].', '.$transactionHotelDetail['hotel']['country'];
                $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            }

            $transaction->transactionStatusId = TransactionStatus::paid();
            $transaction->orderDate = date('Y-m-d');
            $transaction->paymentMethod =$payment_mode;
            $transaction->paymentReferenceNo = $payment_reference_no;
            $transaction->amountPaid = $amount_paid;
            $transaction->currency = $currency;
            $transaction->save();


            if ($cancellation) {
                $daysToCancel = $cancellation->daysToCancel;
                $cancellationFee = $cancellation->cancellationFee;
                $policy = $cancellation->policy;

                if ($cancellation->cancellationFee > 0) {
                    $cancellationCost = $request->input('amountPaid') * ($cancellationFee / 100);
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

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])).' to '.date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            $details = [
                'subject' => 'Masaya Trip: Confirmed Booking - '.$transaction->transactionNumber,
                'firstName' => $transaction->user->firstName,
                'lastName' => $transaction->user->lastName,
                'email' => $transaction->user->email,
                'mobileNo' => $transaction->user->mobileNumber,
                'roomType' => $roomType,
                'hotelName' => $hotelName,
                'hotelNo' => $hotelNo,
                'hotelEmail' => $hotelEmail,
                'dates' => $stayDate,
                'transactionNumber' => $transaction->transactionNumber,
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
                'cancellationLink' => url('/bookings/detail'.Crypt::encryptString($transaction->id)),
                'specialRequest' => $transaction->specialRequest,
                'guests' => $transaction->guestInformation()->get()
            ];

            Mail::to($transaction->user->email)->send(new CustomerConfirmation($details));

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => $transaction->userId,
                'action' => 'Confirmed Hotel Booking',
                'description' => $transaction->transactionNumber.' booking has been confirmed.'
            ]);

            DB::commit();

        } catch (\Throwable $th) {
            DB::rollBack();

        }
    }

    public function cancel($transaction,$reason)
    {
        try {

            DB::beginTransaction();

            $dates = [];
            foreach($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail){

                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $totalAvailability = $room->availability + $transactionHotelDetail['count'];

                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                     ->update(['availability' => $totalAvailability]);

                $roomType = $transactionHotelDetail['room']['roomType']['type'];
                array_push($dates, $transactionHotelDetail['room']['date']);

                $checkIn = $transactionHotelDetail['checkIn'];
                $checkOut = $transactionHotelDetail['checkOut'];
                $count = $transactionHotelDetail['count'];
                $hotelName = $transactionHotelDetail['hotel']['hotelName'];
                $hotelNo = $transactionHotelDetail['hotel']['contactNumber'];
                $hotelEmail = $transactionHotelDetail['hotel']['email'];
                $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
                $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
                $location = $transactionHotelDetail['hotel']['address'].' '.$transactionHotelDetail['hotel']['city'].', '.$transactionHotelDetail['hotel']['country'];
                $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            }

            $transaction->transactionStatusId = TransactionStatus::cancelled();
            $transaction->cancelledDate = date('Y-m-d');
            $transaction->reasonForCancellation = $reason;
            $transaction->save();

            if($transaction->paymentMethod === 'Masaya Points'){
                MasayaPointService::setPoints(auth()->user(),$transaction->amountPaid);
            }

            if ($cancellation) {
                $daysToCancel = $cancellation->daysToCancel;
                $cancellationFee = $cancellation->cancellationFee;
                if ($cancellationFee > 0) {
                    $cancellationCost = $transaction->amountPaid * ($cancellationFee / 100);
                } else {
                    $cancellationCost = 0;
                }
                $policy = $cancellation->policy;
            } else {
                $daysToCancel = 0;
                $cancellationFee = 0;
                $cancellationCost = 0;
                $policy = 'No Cancellation Policy';
            }
            $cancelUntil = date('F j, Y', strtotime('-'.$daysToCancel.'days '.$checkIn));

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])).' to '.date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            $details = [
                'subject' => 'Masaya Trip: Cancelled Booking - '.$transaction->transactionNumber,
                'firstName' => $transaction->user->firstName,
                'lastName' => $transaction->user->lastName,
                'email' => $transaction->user->email,
                'mobileNo' => $transaction->user->mobileNumber,
                'roomType' => $roomType,
                'hotelName' => $hotelName,
                'hotelNo' => $hotelNo,
                'hotelEmail' => $hotelEmail,
                'dates' => $stayDate,
                'transactionNumber' => $transaction->transactionNumber,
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
                'reasonForCancellation' => $transaction->reasonForCancellation,
            ];

            Mail::to($hotelEmail)->send(new HotelCancellation($details));
            Mail::to([$transaction->user->email, $transaction['guestInformation'][0]['email']])->send(new \App\Mail\Hotel\CustomerCancellation($details));
            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => $transaction->userId,
                'action' => 'Customer Cancelled a Hotel Booking',
                'description' => $transaction->transactionNumber.' booking has been cancelled by customer.',
            ]);

            DB::commit();

        } catch (\Throwable $th) {
            DB::rollBack();

        }
    }

    public function generateTransactionNo()
    {
        $currentYear = date('Y');
        $count = Transaction::with('user')->where('transactionNumber', '!=', null)
                ->where('orderDate', '>=', $currentYear.'-01-01')
                ->where('orderDate', '<=', ($currentYear).'-12-31')
                ->get()->count();

        return 'MTI-'.$currentYear.'-'.sprintf('%04d', $count+1);

    }
}
