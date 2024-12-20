<?php

namespace App\Console\Commands;

use App\Models\MemberMasayaPoint;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionStatus;
use Illuminate\Console\Command;

class MasayaPointCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'earn:masayaPoint';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Liquidate member earned masaya points.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // get used transactions with checkout date of >= 3
        $used = TransactionStatus::used();
        $earn = TransactionStatus::earn();
        $transactions = Transaction::whereHas('transactionDeal.transactionHotelDetail', function($query) {
                                            $query->where('checkOut', '<=', date('Y-m-d', strtotime('-3 day now')));
                                        })
                                        ->with('transactionDeal.transactionHotelDetail')
                                        ->where('transactionStatusId', $used)
                                        ->where('paymentMethod', '!=', 'Masaya Points')->get();

        foreach($transactions as $transaction)
        {
            $transaction->transactionStatusId = $earn;
            $transaction->save();

            $member = MemberMasayaPoint::where('userId', $transaction->userId)->first();
            if($member)
            {
                $member->masayaPoints += $transaction->accumulatedMasayaPoints;
                $member->save();
            }
            else
            {
                MemberMasayaPoint::create([
                    'userId' => $transaction->userId,
                    'masayaPoints' => $transaction->accumulatedMasayaPoints,
                    'redeemed' => 0,
                ]);
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => 1,
                'action' => 'SYSTEM: Liquidate Masaya Points',
                'description' => $transaction->transactionNumber. ' accumulated masaya points has been liquidated'
            ]);
        }

        return 0;
    }
}
