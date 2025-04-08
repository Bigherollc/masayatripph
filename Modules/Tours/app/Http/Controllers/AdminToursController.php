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

class AdminToursController extends Controller
{

    public function index($category = null, $subCategory = null,  $touristType = null)
    {
        $data = [
            'pageType' => 'withHeader',
            $category,
            $subCategory,
            $touristType
        ];
        return view('tours::admin.index',$data);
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



            $data = Transaction::with([
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantPolicy',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion',
                'guestInformation',
                'user'
            ])->find(Crypt::decryptString($id));


            $transaction =  TransactionResource::make($data)->toJson();
            event(new TourBooking(Auth::user(), $transaction)); // email on checkout
            //return json_decode($transaction);

            return view('tours::checkout', compact('transaction','id'));



        } catch (\Throwable $th) {
            return redirect('/tours');
        }
    }
}
