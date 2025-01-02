<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmBookingRequest;
use App\Mail\Voucher\Customer\CompleteTourEmail;
use App\Mail\Voucher\Customer\ConfirmTourEmail;
use App\Mail\Voucher\Merchant\MerchantCompleteTourEmail;
use App\Mail\Voucher\Merchant\MerchantConfirmTourEmail;
use App\Models\GuestInformation;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionStatus;
use App\Models\TransactionTravelPackageDetail;
use App\Models\TransactionType;
use App\Models\TravelPackage;
use App\Models\Voucher;
use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class TransactionTravelPackageDetailController extends Controller
{

    public function getTransactions()
    {
        try {
            $transactions = TransactionTravelPackageDetail::select('*')
                            ->whereHas('transactionDeal')
                            ->with('transactionDeal.transaction.guestInformation')
                            ->with('transactionDeal.transaction.transactionStatus')
                            ->with('travelPackage.voucher.voucherImage')
                            ->addSelect(DB::raw('count(transactionDealsId) as count'))
                            ->groupBy('transactionDealsId')
                            ->get();

            return response()->json(['transactions' => $transactions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getAllTransactions()
    {
        try {
           $transactions = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
                        ->with('user')
                        ->with('guestInformation')
                        ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher')
                        ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant')
                        ->get();

            return response()->json(['transactions' => $transactions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function storeTransaction(Request $request)
    {
        try {
            DB::beginTransaction();
            $travelPackage = TravelPackage::with('voucher')->find($request->input('travelPackageId'));
            
            // check if there's enough quantity
            $checkAvailability = new TravelPackageController();
            $checkAvailability = $checkAvailability->checkAvailability($travelPackage->voucherId, $request->input('count'));
            $checkAvailability = json_decode($checkAvailability->getContent());
            if($checkAvailability->message == 'Validation Error'){
                DB::rollBack();
                return $checkAvailability;
            }

            $totalPrice = $travelPackage->voucher->price * $request->input('count');

            $transaction = Transaction::create([
                'userId' => $request->input('userId'),
                'transactionStatusId' => TransactionStatus::cart(),
                'addedToCart' => Carbon::now(),
                'totalPrice' => $totalPrice,
                'unitPrice' => $travelPackage->voucher->price,
            ]);
            $request['transactionId'] = $transaction->id;
            $request['transactionTypeId'] = TransactionType::travelPackageTransactionType();

            $transactionDeal = new TransactionDealController();
            $transactionDeal = $transactionDeal->storeTransactionDeal($request);
            $transactionDeal = json_decode($transactionDeal->getContent());

            // loop to generate x number of vouchers and voucher no
            for($x=1; $x<=$request->input('count'); $x++)
            {
                TransactionTravelPackageDetail::create([
                    'travelPackageId' => $request->input('travelPackageId'),
                    'voucherNo' => $this->generateVoucherNo(),
                    'transactionDealsId' => $transactionDeal->transactionDeal->id,
                    'count' => $request->input('count'),
                    'desiredDate' => $request->input('desiredDate'),
                    'transactionStatusId' => TransactionStatus::cart(),
                ]);
            }

            DB::commit();
            return response()->json(['message' => 'Travel Package Transaction Added!', 'transactionId' => $transaction->id],200);

        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTransactionDetails($id)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage')
                            ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantPolicy')
                            ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions')
                            ->with('guestInformation')
                            ->with('user')
                            ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion')
                            ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion')
                            ->find($id);

            $masayaPoints = 0;
            foreach($transaction['transactionDeal'][0]['transactionTravelPackageDetail'] as $detail){
                $masayaPoints += ($detail['travelPackage']['voucher']['masayaPoints'] * $detail['count']);
            }
            return response()->json(['transaction' => $transaction, 'masayaPoints' => $masayaPoints],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getUserTransactions($id)
    {
        try {
            $transactions = TransactionTravelPackageDetail::select('*')
                            ->whereHas('transactionDeal')
                            ->with('transactionDeal.transaction.guestInformation')
                            ->with('transactionDeal.transaction.transactionStatus')
                            ->with('travelPackage.voucher.voucherImage', function($q){
                                $q->where('isPrimary', 1);
                            })
                            ->addSelect(DB::raw('count(transactionDealsId) as count'))
                            ->groupBy('transactionDealsId')
                            ->whereHas('transactionDeal.transaction', function($query) use ($id){
                                $query->where('userId', $id)->whereNotNull('transactionNumber');
                            }) 
                            ->get()->sortByDesc('created_at');
            return response()->json(['transactions' => $transactions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function confirmBooking(ConfirmBookingRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $transaction = Transaction::with('transactionDeal.transactionTravelPackageDetail.travelPackage')->find($id);

            // check if there's enough quantity
            $checkAvailability = new TravelPackageController();
            $checkAvailability = $checkAvailability->checkAvailability($transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['voucherId'], $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['count']);
            $checkAvailability = json_decode($checkAvailability->getContent());
            if($checkAvailability->message == 'Validation Error'){
                DB::rollBack();
                return $checkAvailability;
            }

            $transaction->specialRequest = $request->input('specialRequest');
            $transaction->transactionStatusId = TransactionStatus::unpaid();
            $transaction->save();

            TransactionTravelPackageDetail::whereHas('transactionDeal', function($query) use ($id){
                $query->where('transactionId', $id);
            })->update([
                'transactionStatusId' =>  TransactionStatus::unpaid(),
                'desiredDate' => $request->input('desiredDate')]);

            
            $mobileNo = $request->input('countryCode').''.$request->input('mobileNo');
            GuestInformation::create([
                'transactionId' => $id,
                'firstName' => $request->input('firstName'),
                'lastName' => $request->input('lastName'),
                'email' => $request->input('email'),
                'mobileNo' => $mobileNo,
            ]);

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Save Guest Information',
                'description' => 'Guest Information has been saved.'
            ]);

            DB::commit();
            return response()->json(['message' => 'Saved Guest Information!', 'transaction' => $transaction],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function paymentSuccess(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            // save transaction
            $paid = TransactionStatus::paid();
            $transaction = Transaction::with('user')
                        ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage')
                        ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions')
                        ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion')
                        ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion')
                        ->with('guestInformation')
                        ->find($id);

            // check if transaction has been paid - using this to validate that action has been made (nagdodoble kasi if the customer click redirect payment from paymaya)
            if($transaction->transactionStatusId == $paid){
                DB::rollBack();
                return response()->json(['message' => 'Successfully Booked!', 'transaction' => $transaction],200);
            }
            
            // only if transaction has no existing transaction number
            if($transaction->transactionNumber == null)
            {
                $transactionNumber = $this->generateTransactionNo()->original;
                $transaction->transactionNumber = $transactionNumber;
            }
            else
            {
                $transactionNumber = $transaction->transactionNumber;
            }

            // update voucher availability count
            $voucher = Voucher::find($transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->travelPackage->voucherId);
            $voucher->quantity -= $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->count;
            $voucher->save();

            $transaction->transactionStatusId = $paid;
            $transaction->orderDate = date('Y-m-d');
            $transaction->paymentMethod = $request->input('paymentMethod');
            $transaction->paymentReferenceNo = $request->input('paymentReferenceNo');
            $transaction->amountPaid = $request->input('amountPaid');
            $transaction->currency = $request->input('currency');
            $transaction->save();

            TransactionTravelPackageDetail::whereHas('transactionDeal', function($query) use ($id){
                $query->where('transactionId', $id);
            })->update(['transactionStatusId' =>  TransactionStatus::paid()]);


            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Paid Tour Voucher',
                'description' => $transaction->transactionNumber.' booking has been confirmed and paid.'
            ]);

            DB::commit();

            $customerEmail[0] = Auth::user()->email;
            if($transaction['guestInformation'][0]['email'] != Auth::user()->email){
                $customerEmail[1] = $transaction['guestInformation'][0]['email'];
            }

            $customerMobile[0] = Auth::user()->mobileNumber;
            if($transaction['guestInformation'][0]['mobileNo'] != Auth::user()->mobileNumber){
                $customerMobile[1] = $transaction['guestInformation'][0]['mobileNo'];
            }

            $emailBody = [
                'subject' => '[TEST BOOKING ONLY] Masaya Trip: Confirm Voucher Booking - '.$transactionNumber,
                'guestInformation' => $transaction['guestInformation'][0],
                'voucherNos' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'],
                'travelPackageDetails' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage'],
                'voucherDetails' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['voucher'],
                'inclusions' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['voucher']['packageInclusion'],
                'exclusions' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['voucher']['packageExclusion'],
                'merchantDetails' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['merchant'],
                'transactionNo' => $transactionNumber,
                'paymentMethod' => $request->input('paymentMethod'),
                'amount' => $request->input('amountPaid'),
                'currency' => $request->input('currency'),
                'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                'specialRequest' => $request->input('specialRequest'),
                'customerMobile' => $customerMobile,
                'customerEmail' => $customerEmail,
                'voucherLink' => env('APP_URL').'/tourBookingDetail/'.Crypt::encryptString($id),
                'desiredDate' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['desiredDate']
            ];

            Mail::to($customerEmail)->send(new ConfirmTourEmail($emailBody));
            Mail::to($transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['merchant']['email'])->send(new MerchantConfirmTourEmail($emailBody));
            return response()->json(['message' => 'Successfully Paid!', 'transaction' => $transaction],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateVoucherNo()
    {
        try {
            $currentYear = date('Y');
            $count =  TransactionTravelPackageDetail::where('voucherNo', '!=', null)
                    ->whereDate('created_at', '>=', $currentYear.'-01-01')
                    ->whereDate('created_at', '<=', ($currentYear).'-12-31')
                    ->get()->count();
            $voucherNo = 'TOUR-'.$currentYear.'-'.sprintf('%04d', $count+1);
            return $voucherNo;
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateTransactionNo()
    {
        try {
            $paid = TransactionStatus::paid();
            $currentYear = date('Y');
            $count = Transaction::with('user')->where('transactionNumber', '!=', null)
                    ->where('orderDate', '>=', $currentYear.'-01-01')
                    ->where('orderDate', '<=', ($currentYear).'-12-31')
                    ->get()->count();
            $transactionNo = 'MASAYA-'.$currentYear.'-'.sprintf('%04d', $count+1);

            // return $transactionNo;
            return response()->json($transactionNo, 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function upcomingVouchers()
    {
        
        try {
            $paid = TransactionStatus::paid();
            $vouchers = TransactionTravelPackageDetail::whereNotNull('voucherNo')
                        ->where('transactionStatusId', $paid)
                        ->with('transactionDeal.transaction.guestInformation')
                        ->with('travelPackage.voucher')
                        ->get();

            return response()->json(['vouchers' => $vouchers], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function completedVouchers()
    {
        
        try {
            $used = TransactionStatus::used();
            $vouchers = TransactionTravelPackageDetail::where('transactionStatusId', $used)
                        ->whereNotNull('voucherNo')
                        ->with('transactionDeal.transaction.guestInformation')
                        ->with('travelPackage.voucher')
                        ->get();

            return response()->json(['vouchers' => $vouchers], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancelledVouchers()
    {
        
        try {
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $vouchers = TransactionTravelPackageDetail::whereIn('transactionStatusId', [$cancelled, $cancelledByMasaya])
                        ->whereNotNull('voucherNo')
                        ->with('transactionDeal.transaction.guestInformation')
                        ->with('travelPackage.voucher')
                        ->get();

            return response()->json(['vouchers' => $vouchers], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function markAsCompleteVoucher($id, MasayaServices $masayaServices)
    {
        try {
            DB::beginTransaction();
            $transaction = TransactionTravelPackageDetail::with('transactionDeal.transaction.guestInformation')
                                ->with('transactionDeal.transaction.user')
                                ->with('travelPackage.voucher.voucherImage')
                                ->with('travelPackage.merchant.merchantTermsAndConditions')
                                ->with('travelPackage.voucher.packageInclusion.voucherInclusion')
                                ->with('travelPackage.voucher.packageExclusion.voucherExclusion')
                                ->find($id);
            $transaction->transactionStatusId = TransactionStatus::used();
            $transaction->consumedAt = Carbon::now();
            $transaction->save();

            $transactionId = $transaction->transactionDeal->transactionId;
            
            // For Email
            $customerEmail[0] = $transaction['transactionDeal']['transaction']['guestInformation'][0]['email'];
            if($transaction['transactionDeal']['transaction']['guestInformation'][0]['email'] != $transaction['transactionDeal']['transaction']['user']['email']){
                $customerEmail[1] = $transaction['transactionDeal']['transaction']['user']['email'];
            }

            $customerMobile[0] =$transaction['transactionDeal']['transaction']['guestInformation'][0]['mobileNo'];
            if($transaction['transactionDeal']['transaction']['guestInformation'][0]['mobileNo'] != $transaction['transactionDeal']['transaction']['user']['mobileNumber']){
                $customerMobile[1] = $transaction['transactionDeal']['transaction']['user']['mobileNumber'];
            }

            $emailBody = [
                'subject' => '[TEST BOOKING ONLY] Masaya Trip: Confirm Voucher Consumption - '.$transaction->voucherNo,
                'guestInformation' => $transaction['transactionDeal']['transaction']['guestInformation'][0],
                'user' => $transaction['transactionDeal']['transaction']['user'],
                'voucherNo' => $transaction->voucherNo,
                'travelPackageDetails' => $transaction['travelPackage'],
                'voucherDetails' => $transaction['travelPackage']['voucher'],
                'inclusions' => $transaction['travelPackage']['voucher']['packageInclusion'],
                'exclusions' => $transaction['travelPackage']['voucher']['packageExclusion'],
                'merchantDetails' => $transaction['travelPackage']['merchant'],
                'transactionNo' =>$transaction['transactionDeal']['transaction']['transactionNumber'],
                'consumedAt' => Carbon::now(),
                'customerMobile' => $customerMobile,
                'customerEmail' => $customerEmail,
                'voucherLink' => env('APP_URL').'/tourBookingDetail/'.Crypt::encryptString($transactionId)
            ];

            DB::commit();
            Mail::to($customerEmail)->send(new CompleteTourEmail($emailBody));
            Mail::to($transaction['travelPackage']['merchant']['email'])->send(new MerchantCompleteTourEmail($emailBody));
            return response()->json(['message' => 'Voucher Marked as Complete!', 'transactionId' => $transactionId], 200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function computeMasayaPoints($transactionId, MasayaServices $masayaServices)
    {
        try {
            DB::beginTransaction();
            $paid = TransactionStatus::paid();
            $vouchers = TransactionTravelPackageDetail::whereNotNull('voucherNo')
                            ->where('transactionStatusId', $paid)
                            ->whereHas('transactionDeal.transaction', function($query) use ($transactionId){
                                $query->where('id', $transactionId);
                            })->get();
            
            // If no unclaimed vouchers, liquidate masaya points
            if(count($vouchers) == 0){
                $transactionDetails = Transaction::where('id', $transactionId)->first();
                if($transactionDetails->paymentMethod != 'Masaya Points'){
                    $currency = $transactionDetails->currency == 'EP' ? 'PHP' : $transactionDetails->currency;
                    
                    $masayaPoints = $masayaServices->convertToUsd($currency, $transactionDetails->totalPrice); 
                    $transactionDetails->accumulatedMasayaPoints = $masayaPoints;
                }
                $transactionDetails->transactionStatusId = TransactionStatus::used();
                $transactionDetails->save();
            }

            DB::commit();
            return response()->json(['message' => 'Masaya Point Computed!'], 200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }

        
    }

    public function cancelVoucher($id)
    {
        try {
            DB::beginTransaction();
            $transaction = TransactionTravelPackageDetail::with('transactionDeal')->find($id);
            $transaction->transactionStatusId = TransactionStatus::cancelledByMasaya();
            $transaction->consumedAt = Carbon::now(); // cancelled at
            $transaction->save();

            $transactionId = $transaction->transactionDeal->transactionId;
            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();

            $transactionDetails = TransactionTravelPackageDetail::whereNotNull('voucherNo')
                            ->whereIn('transactionStatusId', [$paid, $used])
                            ->whereHas('transactionDeal.transaction', function($query) use ($transactionId){
                                $query->where('id', $transactionId);
                            })->get();
                            
            if(empty($transactionDetails))
            {
                Transaction::where('id', $transactionId)->update([
                    'transactionStatusId' => TransactionStatus::cancelledByMasaya(),
                    'reasonForCancellation'  => "Cancelled by Masaya Team",
                    'cancelledDate' => Carbon::now()
                ]);
            }

            DB::commit();
            return response()->json(['message' => 'Voucher Cancelled!'], 200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
