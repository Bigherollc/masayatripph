<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionTransportationDetail;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionTransportationDetailController extends Controller
{
    public function getTransportationTransactions()
    {
        try {
            $transactions = TransactionTransportationDetail::select('*')
                            ->whereHas('transactionDeal')
                            ->with('transactionDeal.transaction.guestInformation')
                            ->with('transactionDeal.transaction.transactionStatus')
                            ->with('transportation.voucher')
                            ->addSelect(DB::raw('count(transactionDealsId) as count'))
                            ->groupBy('transactionDealsId')
                            ->get();

            return response()->json(['transactions' => $transactions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTransportationTransactionDetails($id)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionTransportationDetails.transportation.voucher')->find($id);

            return response()->json(['transaction' => $transaction],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeTransportationTransaction(Request $request)
    {
        try {
            DB::beginTransaction();
            $transaction = new Transaction([
                'userId' => $request->input('userId'),
                'transactionNumber' => $request->input('transactionNumber'),
                'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                'transactionStatusId' => $request->input('transactionStatusId'),
                'orderDate' => $request->input('consumedAt'),
            ]);
            $transaction->save();
            $transactionTypeId = TransactionType::transportationTransactionType();
            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);
            $transactionDeal->save();
            
            $transactionTransportationDetail = new TransactionTransportationDetail([
                'transactionDealsId' => $transactionDeal->id,
                'transportationId' => $request->input('category'),
                'voucherNo' => $this->generateVoucherNo(),
                'count' => $request->input('count'),
            ]);
            $transactionTransportationDetail->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(),
                'action' => "Add Transaction Transportation Detail",
                'description' => "Added " . $transaction->transactionNumber . " in Transaction Transportation Details",
            ]);

            DB::commit();
            return response()->json(['message' => 'Transportation Transaction Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateVoucherNo()
    {
        try {
            $currentYear = date('Y');
            $count =  TransactionTransportationDetail::where('voucherNo', '!=', null)
                    ->whereDate('created_at', '>=', $currentYear.'-01-01')
                    ->whereDate('created_at', '<=', ($currentYear).'-12-31')
                    ->get()->count();
            $voucherNo = 'TRP-'.$currentYear.'-'.sprintf('%04d', $count+1);
            return $voucherNo;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
