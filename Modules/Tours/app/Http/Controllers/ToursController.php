<?php

namespace Modules\Tours\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TravelPackage;
use App\Services\MasayaServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\EmailTemplates\Events\TourBooking;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\Preference\Models\Currency;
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
            $tour = TravelPackage::where('slug', $id)->first();
            if ($tour) {
                $id = Crypt::encryptString($tour->id);
            } else {
                $id = Crypt::decryptString($id);
                $tour = TravelPackage::findOrFail($id);
                return redirect()->to(
                    url('/tours/' . $tour->slug),
                    301
                );
            }
            
            return view('tours::details', compact('id'));
        } catch (\Throwable $th) {
            return redirect('/');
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

            $travel = $data->transactionDeal[0]->transactionTravelPackageDetail[0];
            $package = $travel->travelPackage;
            $voucher = $package->voucher;

            $desiredDate = $travel->desiredDate;
            $rate = $package->rates->where('date', $desiredDate)->first();

            $basePrice = $rate->selling_price ?? $voucher->price;
            $unitPoints = $rate ? $rate->points : $voucher->masayaPoints;

            $currency = session('currency', 'PHP');
            $currency_rate = 1;

            // if ($currency !== ($rate->currency ?? 'PHP')) {
            //     $currencyModel = Currency::where('code', $currency)->first();
            //     if ($currencyModel) {
            //         $currency_rate = $currencyModel->convert_rate;
            //     }
            // }

            $masayaServices = new MasayaServices;
            $convertedPrice = $masayaServices->convertValue($basePrice, $currency);
            $data->unitPrice  = $convertedPrice;
            $data->totalPrice = $convertedPrice * $travel->count;
            $data->currency   = $currency;
            $data->save();

            $userPlan           = Auth::user()->plan->name;
            $membershipDiscount = config("membership.settings.{$userPlan}.discount") ?? 0;
            // $masayaSettings     = MasayaPointsSetting::first()->purchase_ratio;
            $masayaPoints       = $unitPoints * $travel->count;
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
                301
            );
            $id = Crypt::encryptString($tour->id);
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


            $travel = $data->transactionDeal[0]->transactionTravelPackageDetail[0];
            $package = $travel->travelPackage;
            $voucher = $package->voucher;

            $desiredDate = $travel->desiredDate;
            $rate = $package->rates->where('date', $desiredDate)->first();

            $basePrice = $rate->selling_price ?? $voucher->price;
            $unitPoints = $rate ? $rate->points : $voucher->masayaPoints;

            $currency = session('currency', 'PHP');
            $currency_rate = 1;

            // if ($currency !== ($rate->currency ?? 'PHP')) {
            //     $currencyModel = Currency::where('code', $currency)->first();
            //     if ($currencyModel) {
            //         $currency_rate = $currencyModel->convert_rate;
            //     }
            // }

            $masayaServices = new MasayaServices;
            $convertedPrice = $masayaServices->convertValue($basePrice, $currency);
            $data->unitPrice  = $convertedPrice;
            $data->totalPrice = $convertedPrice * $travel->count;
            $data->currency   = $currency;
            $data->save();

            $userPlan           = Auth::user()->plan->name;
            $membershipDiscount = config("membership.settings.{$userPlan}.discount") ?? 0;
            // $masayaSettings     = MasayaPointsSetting::first()->purchase_ratio;
            $masayaPoints       = $unitPoints * $travel->count;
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
