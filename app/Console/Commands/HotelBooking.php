<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionStatus;
use App\Services\MasayaServices;
use Illuminate\Console\Command;
use Modules\MasayaPoints\Services\MasayaPointsService;

class HotelBooking extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:hotel-booking-updates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update booking status of expected guest today.';

    /**
     * Execute the console command.
     */
    public function handle(MasayaServices $masayaServices)
    {
        $transactions = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) {
            $query->whereDate('checkIn', '<=', date('Y-m-d'));
        })
            ->with('transactionDeal.transactionHotelDetail')
            ->where('transactionStatusId', TransactionStatus::paid())
            ->get();

        foreach ($transactions as $transaction) {
            $transaction->transactionStatusId = TransactionStatus::used();;
            if ($transaction->paymentMethod != 'Masaya Points') {
                $currency = $transaction->currency == 'EP' ? 'PHP' : $transaction->currency;

                $masayaPoints = $masayaServices->convertToUsd($currency, $transaction->totalPrice);
                $transaction->accumulatedMasayaPoints = $masayaPoints;

                (new MasayaPointsService)->add($transaction->userId,$masayaPoints,'Hotel Booking Rewards');
            }
            $transaction->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => 1,
                'action' => 'SYSTEM: Booking Status updated to USED.',
                'description' => 'The booking status has been updated to USED.',
            ]);
        }

        return 0;
    }
}
