<?php

namespace Modules\Hotels\Services;

use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;
use Modules\EmailTemplates\Events\HotelBooking;
use Modules\EmailTemplates\Emails\DynamicEmail;
use App\Models\CancellationPolicy;
use App\Models\Room;
use App\Services\MasayaPointService;

class BookingService
{
    public function paid($transaction, $hotel, $payment_reference_no, $payment_mode, $amount_paid = 0, $currency = 'PHP')
    {
        try {

            DB::beginTransaction();

            if ($transaction->transactionNumber == null) {
                $transaction->transactionNumber = $this->generateTransactionNo();
            }

            $transaction->transactionStatusId = TransactionStatus::paid();
            $transaction->orderDate = date('Y-m-d');
            $transaction->paymentMethod = $payment_mode;
            $transaction->paymentReferenceNo = $payment_reference_no;
            $transaction->amountPaid = $amount_paid;
            $transaction->currency = $currency;
            $transaction->save();

            // Fire HotelBooking event instead of sending email directly
            event(new HotelBooking(auth()->user(), $transaction, $hotel));

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => $transaction->userId,
                'action' => 'Confirmed Hotel Booking',
                'description' => $transaction->transactionNumber . ' booking has been confirmed.'
            ]);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }

    public function cancel($transaction, $reason)
    {
        try {

            DB::beginTransaction();

            $dates = [];
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {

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
                $location = $transactionHotelDetail['hotel']['address'] . ' ' . $transactionHotelDetail['hotel']['city'] . ', ' . $transactionHotelDetail['hotel']['country'];
                $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            }

            $transaction->transactionStatusId = TransactionStatus::cancelled();
            $transaction->cancelledDate = date('Y-m-d');
            $transaction->reasonForCancellation = $reason;
            $transaction->save();

            if ($transaction->paymentMethod === 'Masaya Points') {
                MasayaPointService::setPoints(auth()->user(), $transaction->amountPaid);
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
            $cancelUntil = date('F j, Y', strtotime('-' . $daysToCancel . 'days ' . $checkIn));

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])) . ' to ' . date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            $details = [
                'subject' => 'Masaya Trip: Cancelled Booking - ' . $transaction->transactionNumber,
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
                'reservation' => count($dates) . ' night(s), ' . $count . ' room(s)',
                'ratePlan' => $room['ratePlan']['inclusion'],
                'location' => $location,
                'amountPaid' => $transaction->currency . ' ' . number_format($transaction->amountPaid),
                'referenceNo' => $transaction->paymentReferenceNo,
                'paymentMethod' => $transaction->paymentMethod,
                'cancellationFee' => $cancellationFee,
                'currency' => $transaction->currency,
                'cancellationCost' => $cancellationCost,
                'policy' => $policy,
                'reasonForCancellation' => $transaction->reasonForCancellation,
            ];

            Mail::to($hotelEmail)->send(new \App\Mail\Hotel\HotelCancellation($details));
            Mail::to([$transaction->user->email, $transaction['guestInformation'][0]['email']])->send(new \App\Mail\Hotel\CustomerCancellation($details));
            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => $transaction->userId,
                'action' => 'Customer Cancelled a Hotel Booking',
                'description' => $transaction->transactionNumber . ' booking has been cancelled by customer.',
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
            ->where('orderDate', '>=', $currentYear . '-01-01')
            ->where('orderDate', '<=', ($currentYear) . '-12-31')
            ->get()->count();

        return 'MTI-' . $currentYear . '-' . sprintf('%04d', $count + 1);
    }

    public function checkAvailability(Transaction $transaction)
    {
        $transactionDeal = $transaction->transactionDeal()->first();
        if (!$transactionDeal) {
            return true;
        }

        $hotelDetails = $transactionDeal->transactionHotelDetail;
        if ($hotelDetails->isEmpty()) {
            return true;
        }

        foreach ($hotelDetails as $detail) {
            $roomId = $detail->roomId;
            $checkIn = $detail->checkIn;
            $checkOut = $detail->checkOut;
            $requiredCount = $detail->count;

            $room = Room::find($roomId);
            if (!$room) {
                return false;
            }

            // Calculate minimum availability over the stay duration defined by checkIn and checkOut
            // We use the same subquery logic as the details() method to ensure consistency
            $minAvailable = Room::query()
                ->where('hotelId', $room->hotelId)
                ->where('roomTypeId', $room->roomTypeId)
                ->where('ratePlanId', $room->ratePlanId)
                ->where('status', 1)
                ->whereBetween('date', [$checkIn, Carbon::parse($checkOut)->subDay()->format('Y-m-d')])
                ->select(
                    DB::raw('MIN(availability - IFNULL((
                        SELECT SUM(thd.count)
                        FROM transactionHotelDetails thd
                        JOIN transactionDeals td ON thd.transactionDealsId = td.id
                        JOIN transactions t ON td.transactionId = t.id
                        WHERE thd.roomId = rooms.id
                        AND t.transactionStatusId IN (' . TransactionStatus::paid() . ', ' . TransactionStatus::used() . ', ' . TransactionStatus::earn() . ')
                    ), 0)) as availableRooms')
                )
                ->value('availableRooms');

            if ($minAvailable === null) {
                // If no rooms found for dates (unlikely if room exists), fail safe
                return false;
            }

            if ($minAvailable < $requiredCount) {
                return false;
            }
        }

        return true;
    }
}
