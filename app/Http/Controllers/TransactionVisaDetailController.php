<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionType;
use App\Models\TransactionVisaDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionVisaDetailController extends Controller
{

    public function getVisaTransactions()
    {
        try {
            $visaTransactionType = TransactionType::visaTransactionType();
            // $transactions = TransactionDeal::where('transactionTypeId', $visaTransactionType)
            //                 ->whereHas('transactionVisaDetails')
            //                 ->join('transactions', 'transactionDeals.transactionId', '=', 'transactions.id')
            //                 ->join('transactionVisaDetails', 'transactionDeals.id', '=', 'transactionVisaDetails.transactionDealsId')
            //                 ->selectRaw('count(transactionVisaDetails.id) as count, 
            //                             transactionVisaDetails.transactionDealsId as transactionDealsId,
            //                             transactions.*,
            //                             transactionDeals.*')
            //                 ->groupBy('transactionDealsId')
            //                 ->get();

            $transactions = TransactionVisaDetails::select('*')
                            ->whereHas('transactionDeal')
                            ->with('transactionDeal.transaction.guestInformation')
                            ->with('visa.voucher')
                            ->addSelect(DB::raw('count(transactionDealsId) as count'))
                            ->groupBy('transactionDealsId')
                            ->get();

            return response()->json(['transactions' => $transactions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getVisaTransactionDetails($id)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionVisaDetails.visa.voucher')->with('guestInformation')->with('user')->find($id);
            return response()->json(['transaction' => $transaction],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVisaTransaction(Request $request)
    {
        try {
            $transaction = Transaction::create([
                'userId' => $request->input('userId'),
                'transactionNumber' => $request->input('transactionNumber'),
                'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                'transactionStatusId' => $request->input('transactionStatusId'),
                'orderDate' => $request->input('consumedAt'),
            ]);
            $request['transactionId'] = $transaction->id;
            $request['transactionTypeId'] = TransactionType::visaTransactionType();

            $transactionDeal = new TransactionDealController();
            $transactionDeal = $transactionDeal->storeTransactionDeal($request);
            $transactionDeal = json_decode($transactionDeal->getContent());

            for($x=1; $x<=$request->input('quantity'); $x++)
            {
                TransactionVisaDetails::create([
                    'visaId' => $request->input('visaId'),
                    'voucherNo' => $this->generateVoucherNo(),
                    'transactionDealsId' => $transactionDeal->transactionDeal->id
                ]);
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(),
                'action' => "Add Transaction Visa Detail",
                'description' => "Added " . $transaction->transactionNumber . " in Transaction Visa Details",
            ]);

            return response()->json(['message' => 'Visa Transaction Added!'],200);

        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateVoucherNo()
    {
        try {
            $currentYear = date('Y');
            $count = TransactionVisaDetails::where('voucherNo', '!=', null)
                    ->whereDate('created_at', '>=', $currentYear.'-01-01')
                    ->whereDate('created_at', '<=', ($currentYear).'-12-31')
                    ->get()->count();
            $voucherNo = 'VISA-'.$currentYear.'-'.sprintf('%04d', $count+1);
            return $voucherNo;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
