<?php

namespace Modules\Tours\Services;

use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionStatus;
use Illuminate\Support\Facades\DB;
use Modules\EmailTemplates\Events\TourBooking;

class BookingService
{
    public function paid($transaction,$voucher,$travel_package_details,$payment_reference_no,$payment_mode,$amount_paid = 0,$currency = 'PHP')
    {
       try {

            DB::beginTransaction();

            if ($transaction->transactionNumber == null) {
                $transaction->transactionNumber = $this->generateTransactionNo();
            } 

            $voucher->quantity -= $travel_package_details->count;
            $voucher->save();

            $transaction->transactionStatusId = TransactionStatus::paid();
            $transaction->orderDate = date('Y-m-d');
            $transaction->paymentMethod =$payment_mode;
            $transaction->paymentReferenceNo = $payment_reference_no;
            $transaction->amountPaid = $amount_paid;
            $transaction->currency = $currency;
            $transaction->save();

            $travel_package_details->transactionStatusId =  TransactionStatus::paid();
            $travel_package_details->save();

            // Fire TourBooking event to send confirmation email
            event(new TourBooking($transaction->user, $transaction));

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => $transaction->userId,
                'action' => 'Paid Tour Voucher',
                'description' => $transaction->transactionNumber.' booking has been confirmed and paid.',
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
        return 'MASAYA-'.$currentYear.'-'.sprintf('%04d', $count + 1);
    }
}