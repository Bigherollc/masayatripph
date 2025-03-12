<?php

namespace Modules\Checkout\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Modules\Checkout\Services\AirwallexService;
use Modules\Coupon\Models\UserCoupon;
use Modules\Dining\Emails\VoucherMail;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('checkout::index');
    }
    public function createIntent(Request $request,AirwallexService $airwallexService)
    {
        return $airwallexService->createPaymentIntent(
            $request['amount'],
            $request['currency'],
            $request['merchantOrderId'],
            $request['orderId'],
            $request['returnUrl'],
        );
    }

    public function payWithMasaya($id, Request $request)
    {
        try {
            $transaction = Transaction::find($id);

            $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
            $transaction->transactionStatusId = $status->id;
            $transaction->transactionNumber = $this->generateTransactionNo();
            $transaction->paymentMethod = 'Masaya Points';
            $transaction->amountPaid = $request['amount'];
            $transaction->save();

            return $this->success();
        }catch (\Exception $exception){
            throw $exception;
        }
    }
    public function updateIntent(Request $request,$id,AirwallexService $airwallexService)
    {
        return $airwallexService->updatePaymentIntent(
            $id,
            $request['amount'],
            $request['metadata'],
            $request['returnUrl'],
        );
    }
     public function getIntent($id,AirwallexService $airwallexService)
    {
        return $airwallexService->retrievePaymentIntent($id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function paymentSuccess($id,AirwallexService $airwallexService)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionType')->find($id);

            $intent = $airwallexService->retrievePaymentIntent($transaction->intentId);

            $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
            $transaction->transactionStatusId = $status->id;
            $transaction->transactionNumber = $this->generateTransactionNo();
            $transaction->paymentMethod = $intent['latest_payment_attempt']['payment_method']['type'];
            $transaction->currency = $intent['currency'];
            $transaction->amountPaid = $intent['amount'];
            $transaction->save();


            if(isset($intent['metadata'])) {
                $coupon = UserCoupon::where('coupon_id', $intent['metadata']['coupon'])
                    ->where('user_id', Auth::id())
                    ->first();

                $coupon->update([
                    'isRedeemed' => true
                ]);
            }

            if ($transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
                Mail::to(auth()->user()->email)->send(new VoucherMail($transaction));
            }

            return $this->success();
        }catch (\Exception $exception){
            throw $exception;
        }


    }
    public function generateTransactionNo()
    {
        try {
            $paid = TransactionStatus::paid();
            $currentYear = date('Y');
            $count = Transaction::where('transactionNumber', '!=', null)->count();
            $transactionNo = 'MASAYA-'.$currentYear.'-'.sprintf('%04d', $count + 1);

            // return $transactionNo;
            return $transactionNo;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function payWithMasayaPoint($id)
    {

        return $this->success();

    }

    public function success(){
        return view('checkout::payment-success');
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('checkout::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('checkout::edit');
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        //
    }

    public function attachIntentId($tran_id,$intent_id)
    {
        $transaction = Transaction::find($tran_id);
        $transaction->update([
           'intentId' => $intent_id
        ]);
    }
}
