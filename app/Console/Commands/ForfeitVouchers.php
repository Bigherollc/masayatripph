<?php

namespace App\Console\Commands;

use App\Models\MemberMasayaPoint;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use App\Models\Voucher;
use App\Services\MasayaServices;
use Illuminate\Console\Command;

class ForfeitVouchers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'forfeit:voucher';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically forfeits expired and unused vouchers.';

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
        $masayaServices = new MasayaServices();
        $expiredVouchers = Voucher::whereDate('validUntil', '<', date('Y-m-d'))->get();
        $paid = TransactionStatus::paid();
        $forfeited = TransactionStatus::forfeited();

        foreach($expiredVouchers as $voucher){
            $transactions = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail.travelPackage', function($query) use ($voucher) {
                $query->where('voucherId', $voucher->id);
            })->where('transactionStatusId', $paid)->get();

            foreach($transactions as $transaction){
                if($transaction->paymentMethod != 'Masaya Points'){
                    $currency = $transaction->currency == 'EP' ? 'PHP' : $transaction->currency;
                    
                    $masayaPoints = $masayaServices->convertToUsd($currency, $transaction->amountPaid);
                    $transaction->accumulatedMasayaPoints = $masayaPoints;
                    $transaction->transactionStatusId = $forfeited;
                    $transaction->save();

                    $member = MemberMasayaPoint::where('userId', $transaction->userId)->first();
                    if($member)
                    {
                        $member->masayaPoints += $masayaPoints;
                        $member->save();
                    }
                    else
                    {
                        MemberMasayaPoint::create([
                            'userId' => $transaction->userId,
                            'masayaPoints' => $masayaPoints,
                            'redeemed' => 0,
                        ]);
                    }
                }
            }
        }

        return 0;
       
    }
}
