<?php

namespace Modules\Hotels\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionActionHistory;
use App\Models\CancellationPolicy;
use App\Models\GuestInformation;
use App\Models\Room;

class BookingService
{
    public function paid($transaction,$payment_reference_no,$payment_mode,$amount_paid = 0,$currency = 'PHP')
    {
        try {
            
            DB::beginTransaction();

            if($transaction->transactionNumber == null){
                $transaction->transactionNumber = $this->generateTransactionNo();
            } 

            foreach($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail){
                
                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $remainingAvailability = $room->availability - $transactionHotelDetail['count'];
        

                // update room availability count
                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                    ->update(['availability' => $remainingAvailability]);
            }

            $transaction->transactionStatusId = TransactionStatus::paid();
            $transaction->orderDate = date('Y-m-d');
            $transaction->paymentMethod =$payment_mode;
            $transaction->paymentReferenceNo = $payment_reference_no;
            $transaction->amountPaid = $amount_paid;
            $transaction->currency = $currency;
            $transaction->save();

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

            foreach($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail){
                
                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $totalAvailability = $room->availability + $transactionHotelDetail['count'];

                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                     ->update(['availability' => $totalAvailability]);
            }

            $transaction->transactionStatusId = TransactionStatus::cancelled();
            $transaction->cancelledDate = date('Y-m-d');
            $transaction->reasonForCancellation = $reason;
            $transaction->save();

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
