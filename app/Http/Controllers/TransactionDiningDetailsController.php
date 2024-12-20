<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionDiningDetailRequest;
use App\Models\ActionHistory;
use App\Models\Dining;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionDiningDetails;
use App\Models\TransactionType;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionDiningDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $transactionDiningDetails = TransactionDiningDetails::with('transactionDeals.transaction.user')->with('dining.voucher')->with('dining.merchant')->get();

            return response()->json(['message' => 'success', 'transactionDiningDetails' => $transactionDiningDetails], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TransactionDiningDetailRequest $request)
    {
        try {
            DB::beginTransaction();
            $transaction = new Transaction([
                'userId' => $request->post('userId'),
                'transactionNumber' => $request->post('transactionNumber'),
                'paymentReferenceNo' => $request->post('paymentReferenceNo'),
                'transactionStatusId' => $request->post('transactionStatusId'),
                'orderDate' => $request->post('consumedAt'),
            ]);
            $transaction->save();
            $transactionTypeId = TransactionType::where('transactionType', 'Dining')->first()->id;
            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);
            $transactionDeal->save();

            $transactionDiningDetail = new TransactionDiningDetails([
                'transactionDealsId' => $transactionDeal->id,
                'diningId' => $request->post('diningId'),
                'voucherNo' => $request->post('voucherNo'),
                'count' => $request->post('quantity'),
                'consumedAt' => $request->post('consumedAt'),
            ]);

            $transactionDiningDetail->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(), 
                'action' => "Add Transaction Dining Detail",
                'description' => "Added " . $transaction->transactionNumber . " in Transaction Dining Details",
            ]);

            DB::commit();
            return response()->json(['message' => 'Transaction Dining Detail Created', 'id' => $transactionDiningDetail->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $transactionDiningDetail = TransactionDiningDetails::with('transactionDeals.transaction.user')->with('transactionDeals.transaction.transactionStatus')->with('dining.voucher')->with('dining.merchant')->find($id);

            return response()->json(['message' => 'success', 'transactionDiningDetail' => $transactionDiningDetail], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TransactionDiningDetailRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $transactionDiningDetail = TransactionDiningDetails::find($id);
            $transactionDeal = TransactionDeal::find($transactionDiningDetail->transactionDealsId);
            $transaction = Transaction::find($transactionDeal->transactionId);
            $transaction->userId = $request->post('userId');
            $transaction->transactionNumber = $request->post('transactionNumber');
            $transaction->paymentReferenceNo = $request->post('paymentReferenceNo');
            $transaction->transactionStatusId = $request->post('transactionStatusId');
            $transaction->orderDate = $request->post('consumedAt');
            $transaction->save();

            $transactionDiningDetail->diningId = $request->post('diningId');
            $transactionDiningDetail->voucherNo = $request->post('voucherNo');
            $transactionDiningDetail->count = $request->post('quantity');
            $transactionDiningDetail->consumedAt = $request->post('consumedAt');

            $transactionDiningDetail->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(), 
                'action' => "Update Transaction Dining Detail",
                'description' => "Updated " . $transaction->transactionNumber . " in Transaction Dining Details",
            ]);

            DB::commit();
            return response()->json(['message' => 'Transaction Dining Detail Updated', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        try {
            $transactionDiningDetail = TransactionDiningDetails::with('transactionDeals.transaction')->find($id);

            TransactionActionHistory::create([
                'transactionId' => $transactionDiningDetail->transaction_deals->transaction->id,
                'userId' => auth()->id(), 
                'action' => "Delete Transaction Dining Detail",
                'description' => "Deleted " . $transactionDiningDetail->transaction_deals->transaction->transactionNumber . " in Transaction Dining Details",
            ]);

            $transactionDiningDetail->delete();

            return response()->json(['message' => 'Transaction Dining Detail Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function voucherNo(Request $request)
    {
        try {
            $currentYear = date('Y');
            $dining = Dining::with('voucher')->where('id', $request->post('diningId'))->first();
            $count = TransactionDiningDetails::with('dining')->where('voucherNo', '!=', null)
                    ->where('created_at', '>=', $currentYear.'-01-01')
                    ->where('created_at', '<=', ($currentYear).'-12-31')
                    ->get()->count();
            $voucherNo = $dining['voucher']['voucherName'].'-'.$currentYear.'-'.sprintf('%04d', $count+1);

            return response()->json($voucherNo, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
