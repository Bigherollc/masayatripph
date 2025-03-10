<?php

namespace Modules\Checkout\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Checkout\Services\AirwallexService;
use Modules\Coupon\Models\UserCoupon;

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
    public function updateIntent(Request $request,$id,AirwallexService $airwallexService)
    {
        return $airwallexService->updatePaymentIntent(
            $id,
            $request['amount'],
            $request['orderId'],
        );
    }
     public function getIntent($id,AirwallexService $airwallexService)
    {
        return $airwallexService->retrievePaymentIntent($id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function paymentSuccess($id,$currency,$amount,$couponId = null)
    {
        $transaction = Transaction::find($id);
        $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
        $transaction->transactionStatusId = $status->id;
        $transaction->paymentMethod = 'airwallex';
        $transaction->currency = $currency;
        $transaction->amountPaid = (double)json_decode($amount);
        $transaction->save();

        if($couponId){
            $coupon = UserCoupon::where('couponId', $couponId)
                ->where('user_id', Auth::id())
                ->first();

            $coupon->update([
                'isRedeemed' => true
            ]);
        }

        return $this->success();

    }
    public function payWithMasayaPoint($id)
    {

        return $this->success();

    }

    public function success(){
        return view('checkout::payment-success');
    }

    /**
     * Store a newly created resource in storage.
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
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
