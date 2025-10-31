<?php
namespace Modules\Tours\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\EmailTemplates\Events\TourBooking;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\Tours\Transformers\TransactionResource;

class ToursController extends Controller
{

    public function __construct()
    {
        // $this->middleware(['permission:tours list,admin'])->only('index');
        // $this->middleware(['permission:tours details,admin'])->only(['details']);
        // $this->middleware(['permission:tours checkout,admin'])->only('checkout');
    }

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

            if (Auth::check() && ! Auth::user()->isCustomer()) {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $data = Transaction::with([
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantPolicy',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.rates',
                'guestInformation',
                'user',
            ])->find(Crypt::decryptString($id));
            $userPlan           = Auth::user()->plan->name;
            $membershipDiscount = config("membership.settings.{$userPlan}.discount") ?? 0;
            $masayaSettings     = MasayaPointsSetting::first()->purchase_ratio;
            $masayaPoints       = $data->totalPrice / $masayaSettings;
            $transaction        = TransactionResource::make($data)->toJson();

            event(new TourBooking(Auth::user(), $transaction)); // email on checkout
                                                                //return json_decode($transaction);
            $paymentMethods = PaymentMethod::where('active_status', 1)->pluck('method');
            return view('tours::checkout', [
                'transaction'        => $transaction,
                'id'                 => $id,
                'payment_methods'    => $paymentMethods,
                'masayaPoints'       => $masayaPoints,
                'membershipDiscount' => $membershipDiscount,
            ]);

        } catch (\Throwable $th) {
            return redirect('/tours');
        }
    }
}
