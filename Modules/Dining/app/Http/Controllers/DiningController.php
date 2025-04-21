<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\UserVoucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Services\MasayaServices;
use Modules\EmailTemplates\Events\DiningBooking;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\PaymentGateways\Models\PaymentGateway;
use App\Models\TransactionStatus;

class DiningController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dining::client.index');
    }

    public function checkout($transactionId)
    {
        try
        {
            if (Auth::check() && !Auth::user()->isCustomer())
            {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $transaction        = Transaction::with(['userVouchers.voucherRestaurant.restaurant.images', 'user.masayaPoints'])->find(Crypt::decryptString($transactionId));
            $user_voucher       = $transaction->userVouchers->first();
            $userPlan           = strTolower(Auth::user()->plan->name);
            $membershipDiscount = config("membership.settings.{$userPlan}.discount") ?? 0;
            event(new DiningBooking(Auth::user(), $transaction)); // email on checkout
            return view('dining::client.checkout', [
                'transaction'           => $transaction,
                'user_voucher'          => $user_voucher,
                'voucher_restaurant'    => $user_voucher->voucherRestaurant->first(),
                'restaurant'            => $user_voucher->voucherRestaurant->restaurant->first(),
                'masaya_points'         => $transaction->user->masayaPoints->first(),
                'profile'               => $transaction->user->profile->first(),
                'payment_gateways'      => PaymentGateway::select('gateway','active')->get(),
                'payment_methods'       => PaymentMethod::where('active_status', 1)->pluck('method'),
                'user'                  => auth()->user(),
                'masayaPurchaseRatio'   => $transaction["masayaPurchaseRatio"],
                'membershipDiscount'    => $membershipDiscount,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Show the specified resource.
     */
    public function partner()
    {
        $user = Auth::user();

        if (!empty($user)) {
            if (!$user->isDiningAdmin()) abort(403);

            $restaurant = $user->diningDetails()->restaurant;

            $data = [
                'id' => $user->id,
                'name' => $user->firstName . ' ' . $user->lastName,
                'designation' => $user->diningDetails()->designation,
                'restaurant' => $restaurant,
            ];

            return view('dining::partner', compact('data'));
        }
    }

    public function getUserVoucher($code)
    {
        if (empty($code)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Voucher code cannot be empty'
            ]);
        }

        $userVoucher = UserVoucher::where('unique_identifier', $code)->first();

        if (!$userVoucher) {
            return response()->json([
                'status' => 'error',
                'message' => 'Voucher not found'
            ]);
        }

        if ($userVoucher->is_redeem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Voucher already redeemed'
            ]);
        }

        $voucherRestaurantDetails = $userVoucher->voucherRestaurantDetails();

        return response()->json([
            'status' => 'success',
            'voucher' => $voucherRestaurantDetails
        ]);
    }

    public function redeemUserVoucher(UserVoucher $userVoucher)
    {
        if ($userVoucher->is_redeem) {
            return response()->json([
                'status' => 'error',
                'message' => 'Voucher already redeemed'
            ]);
        }

        $user = Auth::user();
        if ($user->isDiningAdmin()) $userVoucher->processed_by = $user->id;

        $userVoucher->is_redeem = true;
        $userVoucher->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Voucher successfully redeemed'
        ]);
    }

}
