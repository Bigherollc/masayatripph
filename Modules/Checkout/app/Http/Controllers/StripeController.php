<?php

namespace Modules\Checkout\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use App\Services\BookingService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Modules\Checkout\Models\PaymentIntent;
use Modules\Checkout\Services\AirwallexService;
use Modules\Coupon\Models\UserCoupon;
use Modules\Dining\Emails\VoucherMail;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\PaymentGateway\Models\PaymentMethodCredentials;
use Modules\PaymentGateways\Models\PaymentGateway;
use Stripe\Stripe as StripeGateway;
use Stripe\StripeClient;

class StripeController extends Controller
{
    public function initiatePayment(Request $request)
    {
        StripeGateway::setApiKey('pk_test_518MxceHsh9y4DIA4WQdBDPwqdaQgW3cryuXBmICVEtbCFVzw4YL2BGPFmZyymeUnLWXk491lQAAZaNukqQKFqFih00R3Bu0anh');

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount * 100,
                'currency' => $request->currency,
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

        } catch (Exception $e) {
            dd($e->getMessage());
        }

        return [
            'token' => (string)Str::uuid(),
            'client_secret' => $paymentIntent->client_secret
        ];
    }

    public function paymentSuccess($intentID,$transactionId)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionType')->find($transactionId);

            if($transaction->transactionStatusId !== 4){
                $intent = PaymentIntent::find($intentID);

                $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
                $transaction->transactionStatusId = $status->id;
                $transaction->transactionNumber = $this->generateTransactionNo();
                $transaction->paymentMethod = 'stripe';
                $transaction->currency = $intent->currency;
                $transaction->amountPaid = $intent->amount;
                $transaction->totalPrice = $intent->amount;
                $transaction->unitPrice = $intent->amount;
                $transaction->save();

                $intent->update(['status' => \App\Enums\TransactionStatus::PAID]);


                if(isset($intent->metadata)) {
                    $coupon = UserCoupon::where('coupon_id', optional($intent->metadata)->coupon_id)
                        ->where('user_id', Auth::id())
                        ->first();

                    if($coupon){
                        $coupon->update([
                            'isRedeemed' => true
                        ]);
                    }
                }

                try {
                    if ($transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
                        Mail::to(auth()->user()->email)->send(new VoucherMail($transaction));
                    }
                } catch (\Throwable $th) {
                    //throw $th;
                }
            }
            else{
                return redirect('/');
            }


            return (new CheckoutController())->success($transactionId);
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
    public function success(){
        return view('checkout::payment-success');
    }

    public function createIntent(Request $request){
//        $stripe = PaymentGateway::where('gateway', 'stripe')->latest()->first();
//
//        abort_if(!$stripe,402);

//        $credentials = json_decode($stripe->credentials,true);
        $pm = PaymentMethod::with('paymentMethodCredentials')->where('method', 'Stripe')->first();
        $pmc = PaymentMethodCredentials::where('payment_method_id', $pm->id)->latest()->first();
        $credentials = json_decode($pmc?->credentials);
        $stripe = new StripeClient($credentials->STRIPE_SECRET);

        $intent = PaymentIntent::create([
            'amount' => $request->amount,
            'currency' => $request->currency,
            'automatic_payment_methods' => [
                'enabled' => true,
            ],
            'stripe_payment_intent_id' => Str::uuid(),
            'metadata' => [
                'coupon' => $request->userCoupons,
                'masaya_points' => $request->count ?? 0
            ],
        ]);

        $url = url("/stripe/{$intent->id}/checkout/{$request->transactionId}/success");
        if($request->has('success_url')){
            $url = url($request->success_url.'/'.$intent->id);
        }


        $checkout = $stripe->paymentIntents->create([
            'amount' => $request->amount * 100,
            'currency' => strtolower($request->currency),
            'automatic_payment_methods' => ['enabled' => true],
        ]);

        return response()->json(collect($checkout)->merge(['url' => $url,'intentId' => $intent->id]));
    }
    public function updateIntent(Request $request,$id){
        $pm = PaymentMethod::with('paymentMethodCredentials')
            ->where('method', 'Stripe')->first();
        $pmc = PaymentMethodCredentials::where('payment_method_id', $pm->id)->latest()->first();
        $credentials = json_decode($pmc?->credentials);
        $stripe = new StripeClient($credentials->STRIPE_SECRET);



        $intent = PaymentIntent::find($request['intent_id']);
        $intent->update([
            'amount' => $request->amount,
            'currency' => $request->currency,
            'automatic_payment_methods' => [
                'enabled' => true,
            ],
            'stripe_payment_intent_id' => Str::uuid(),
            'metadata' => [
                'coupon' => $request->userCoupons,
            ],
        ]);

        $url = url("/stripe/{$intent->id}/checkout/{$request->transactionId}/success");
        if($request->has('success_url')){
            $url = url($request->success_url.'/'.$intent->id);
        }

        $checkout = $stripe->paymentIntents->update($id,[
            'amount' => $request->amount * 100,
            'currency' => strtolower($request->currency),
            'automatic_payment_methods' => ['enabled' => true],

        ]);

        return response()->json(collect($checkout)->merge(['url' => $url,'intentId' => $intent->id]));
    }

    public function getSession(Request $request)
    {


        $pm = PaymentMethod::with('paymentMethodCredentials')->where('method', 'Stripe')->first();
        $pmc = PaymentMethodCredentials::where('payment_method_id', $pm->id)->latest()->first();
        $credentials = json_decode($pmc?->credentials);
        $stripe = new StripeClient($credentials->STRIPE_SECRET);




         $intent = PaymentIntent::create([
            'amount' => $request->amount ,
            'currency' => $request->currency,
            'automatic_payment_methods' => [
                'enabled' => true,
            ],
             'stripe_payment_intent_id' => Str::uuid(),
             'metadata' => [
                 'coupon' => $request->userCoupons,
                 'masaya_points' => $request->masaya_points,
             ],
        ]);



         $url = url("/stripe/{$intent->id}/checkout/{$request->transactionId}/success");
         if($request->has('success_url')){
             $url = url($request->success_url.'/'.$intent->id);
         }

        $checkout = $stripe->checkout->sessions->create([
            'success_url' => $url,
            'cancel_url' => 'http://masayatripph.test/',
            'mode' => 'payment',
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => strtolower($request->currency),
                        'unit_amount' => $request->amount * 100,
                        'product_data' => [
                            'name' => 'Book',
                        ]
                    ],
                    'quantity' => 1,
                ]
            ]
        ]);

        return response()->json($checkout);

    }

    public function getKey()
    {
        $pm = PaymentMethod::with('paymentMethodCredentials')->where('method', 'Stripe')->first();
        $pmc = PaymentMethodCredentials::where('payment_method_id', $pm->id)->latest()->first();
        $credentials = json_decode($pmc?->credentials);
        $stripe = $credentials->STRIPE_KEY;

        return response()->json($stripe);
    }

}
