<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionDiningDetailRequest;
use App\Models\Dining;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionDiningDetails;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Dining\Models\VoucherRestaurant;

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
     * Store a newly created resource in storage-setting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TransactionDiningDetailRequest $request)
    {
        $voucherNo = VoucherRestaurant::where('id', $request->input('diningId'))->first();
           \Log::info('Voucher request data:', $request->all());
\Log::info('Voucher model details:', $voucherNo ? $voucherNo->toArray() : ['message' => 'Voucher not found']);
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
            $transactionTypeId = TransactionType::where('transactionType', 'Dining')->first()->id;
            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);
            $transactionDeal->save();
            $voucherNo = VoucherRestaurant::where('id', $request->input('diningId'))->first();

            $transactionDiningDetail = new TransactionDiningDetails([
                'transactionDealsId' => $transactionDeal->id,
                'voucher_id' => $request->input('diningId'),
                'voucherNo' => $voucherNo->unique,
                'count' => $request->input('quantity'),
                'consumedAt' => $request->input('consumedAt') ?? now()->format('Y-m-d'),
            ]);

            $transactionDiningDetail->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(),
                'action' => 'Add Transaction Dining Detail',
                'description' => 'Added '.$transaction->transactionNumber.' in Transaction Dining Details',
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
     * Update the specified resource in storage-setting.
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
            $transaction->userId = $request->input('userId');
            $transaction->transactionNumber = $request->input('transactionNumber');
            $transaction->paymentReferenceNo = $request->input('paymentReferenceNo');
            $transaction->transactionStatusId = $request->input('transactionStatusId');
            $transaction->orderDate = $request->input('consumedAt');
            $transaction->save();

            $transactionDiningDetail->diningId = $request->input('diningId');
            $transactionDiningDetail->voucherNo = $request->input('voucherNo');
            $transactionDiningDetail->count = $request->input('quantity');
            $transactionDiningDetail->consumedAt = $request->input('consumedAt');

            $transactionDiningDetail->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(),
                'action' => 'Update Transaction Dining Detail',
                'description' => 'Updated '.$transaction->transactionNumber.' in Transaction Dining Details',
            ]);

            DB::commit();

            return response()->json(['message' => 'Transaction Dining Detail Updated', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage-setting.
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
                'action' => 'Delete Transaction Dining Detail',
                'description' => 'Deleted '.$transactionDiningDetail->transaction_deals->transaction->transactionNumber.' in Transaction Dining Details',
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
            $dining = Dining::with('voucher')->where('id', $request->input('diningId'))->first();
            $count = TransactionDiningDetails::with('dining')->where('voucherNo', '!=', null)
                ->where('created_at', '>=', $currentYear.'-01-01')
                ->where('created_at', '<=', ($currentYear).'-12-31')
                ->get()->count();
            $voucherNo = $dining['voucher']['voucherName'].'-'.$currentYear.'-'.sprintf('%04d', $count + 1);

            return response()->json($voucherNo, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
