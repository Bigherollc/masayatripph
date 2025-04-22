<?php

namespace Modules\Checkout\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Transaction;
use App\Models\TransactionDeal;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use App\Models\User;
use App\Services\BookingService;
use App\Services\MasayaPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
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

            if( MasayaPointService::deductPoints(auth()->user(),(int)$request['amount'])){
                $transaction = Transaction::find($id);

                $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
                $transaction->transactionStatusId = $status->id;
                $transaction->transactionNumber = $this->generateTransactionNo();
                $transaction->paymentMethod = \App\Enums\TransactionPaymentMethods::MASAYA_POINTS->value;
                $transaction->amountPaid = $request['amount'];
                $transaction->save();

                $deals = TransactionDeal::where('transactionId', $transaction->id)->first();

                if ($transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
                    Mail::to(auth()->user()->email)->send(new VoucherMail($transaction));
                }

                if($deals && $deals->transactionTypeId === 2){
                    return response()->json(['message' => 'Success'], 200);
                }else{
                    return $this->success($id);
                }
            }
            else{
                return response()->json([
                    'message' => 'Insufficient Masaya Points'
                ], 402);
            }
        }catch (\Exception $exception){
            return response()->json([
                'message' => 'An error occurred',
                'error' => $exception->getMessage()
            ], 500);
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

            if($transaction->transactionStatusId !== 4) {
                $intent = $airwallexService->retrievePaymentIntent($transaction->intentId);

                $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
                $transaction->transactionStatusId = $status->id;
                $transaction->transactionNumber = $this->generateTransactionNo();
                $transaction->paymentMethod = $intent['latest_payment_attempt']['payment_method']['type'];
                $transaction->currency = $intent['currency'];
                $transaction->amountPaid = $intent['amount'];
                $transaction->save();


                if (isset($intent['metadata'])) {
                    $coupon = UserCoupon::where('coupon_id', $intent['metadata']['coupon'])
                        ->where('user_id', Auth::id())
                        ->first();

                    if ($coupon)
                        $coupon->update([
                            'isRedeemed' => true
                        ]);
                }

                if ($transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
                    Mail::to(auth()->user()->email)->send(new VoucherMail($transaction));
                }
            }else{
                return redirect('/');
            }

            return $this->success($transaction->id);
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

        return $this->success($id);

    }

    public function success($transactionId = null)
    {

        $transaction = Transaction::query()
            ->leftJoin('transactionDeals', 'transactions.id', '=', 'transactionDeals.transactionId')
            ->leftJoin('transactionTypes', 'transactionTypes.id', '=', 'transactionDeals.transactionTypeId')
            ->leftJoin('transactionTravelPackageDetails', 'transactionTravelPackageDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('travelPackages', 'travelPackages.id', '=', 'transactionTravelPackageDetails.travelPackageId')
            ->leftJoin('vouchers', 'travelPackages.voucherId', '=', 'vouchers.id')
            ->leftJoin('voucherImages', function ($join) {
                $join->on('voucherImages.voucherId', '=', 'vouchers.id')
                    ->where('voucherImages.isPrimary', 1)
                    ->orderBy('voucherImages.created_at', 'desc');

            })
            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
            ->leftJoin('hotelImages', function ($join) {
                $join->on('hotelImages.hotelId', '=', 'hotels.id')
                    ->where('hotelImages.isPrimary', 1)
                    ->orderBy('hotelImages.created_at', 'desc');
            })
            ->where('transactions.transactionStatusId', 3)
            ->select([
                'transactions.id',
                'hotels.hotelName',
                'hotels.city',
                'hotels.country',
                'hotels.latitude',
                'hotels.longitude',
                'hotels.contactNumber',
                'transactionTypes.transactionType',
                'transactionTravelPackageDetails.desiredDate',
                'transactionTravelPackageDetails.pax',
                'vouchers.city  as tourCity',
                'vouchers.country  as tourCountry',
                'vouchers.voucherName  as tourName',
                'voucherImages.imagePath  as tourImage',
                'hotels.email',
                'roomTypes.bedConfiguration',
                'roomTypes.type',
                'transactionHotelDetails.checkIn',
                'transactionHotelDetails.checkOut',
                'hotelImages.imagePath as image',
                'transactionHotelDetails.hotelId'
            ])
            ->find($transactionId);

        BookingService::sendMail($transactionId);

        if ($transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
            $transactionDetails = Transaction::where('id', $transactionId)->first();
            return view('dining::client.payment-success', compact('transaction', 'transactionDetails'));
        }

        return view('checkout::payment-success', compact('transaction'));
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
    public function cancelBooking($id)
    {
        $transactionId = Crypt::decryptString($id);

        $transaction = Transaction::query()->find($transactionId);

        if ($transaction->paymentMethod == \App\Enums\TransactionPaymentMethods::MASAYA_POINTS->value && TransactionStatus::cancelled() != $transaction->transactionStatusId) {
            $user = User::query()->findOrFail($transaction->userId);

            MasayaPointService::revertPoints($user,(int)$transaction->amountPaid);
        }

        $transaction->update([
            'transactionStatusId' => TransactionStatus::cancelled(),
        ]);

        $transaction = Transaction::query()
            ->leftJoin('transactionDeals', 'transactions.id', '=', 'transactionDeals.transactionId')
            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
            ->leftJoin('hotelImages', function ($join) {
                $join->on('hotelImages.hotelId', '=', 'hotels.id')
                    ->where('hotelImages.isPrimary', 1)
                    ->orderBy('hotelImages.created_at', 'desc');
            })
            ->select([
                'transactions.id',
                'hotels.hotelName',
                'hotels.city',
                'hotels.country',
                'hotels.latitude',
                'hotels.longitude',
                'hotels.contactNumber',
                'hotels.email',
                'roomTypes.bedConfiguration',
                'roomTypes.type',
                'transactionHotelDetails.checkIn',
                'transactionHotelDetails.checkOut',
                'hotelImages.imagePath as image',
                'transactionHotelDetails.hotelId'
            ])
            ->find($transactionId);

        return view('checkout::cancelled', compact('transaction'));
    }

    public function attachIntentId($tran_id,$intent_id)
    {
        $transaction = Transaction::find($tran_id);
        $transaction->update([
           'intentId' => $intent_id
        ]);
    }
}
