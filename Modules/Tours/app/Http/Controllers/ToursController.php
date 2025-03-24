<?php

namespace Modules\Tours\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\EmailTemplates\Events\TourBooking;
use Modules\Tours\Transformers\TransactionResource;

class ToursController extends Controller
{

    public function index()
    {
        return view('tours::index');
    }

    public function details($id)
    {
        try {

            return view('tours::details', compact('id'));

        } catch (\Throwable $th) {
            return redirect('/tours');
        }
    }

    public function checkout($id)
    {
        try {

            if(Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }



            $data = Transaction::with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantPolicy')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions')
                ->with('guestInformation')
                ->with('user')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion')
                ->find(Crypt::decryptString($id));

            $transaction =  TransactionResource::make($data)->toJson();
            event(new TourBooking(Auth::user(), $transaction)); // email on checkout
            //return json_decode($transaction);

            return view('tours::checkout', compact('transaction','id'));



        } catch (\Throwable $th) {
            return redirect('/tours');
        }
    }
}
