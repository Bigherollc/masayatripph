<?php
namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Models\Transaction;
use App\Services\MasayaServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\UserVoucher;
use Modules\EmailTemplates\Events\DiningBooking;
use Modules\PaymentGateways\Models\PaymentGateway;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\Preference\Models\Currency;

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
            if (Auth::check() && ! Auth::user()->isCustomer()) {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $currency =  session('currency', 'PHP');

            

            $transaction        = Transaction::with(['userVouchers.voucherRestaurant.restaurant.images', 'user.masayaPoints'])->find(Crypt::decryptString($transactionId));
            // dd($transaction->userVouchers->first()->voucherRestaurant->masaya_points);
            
            $user_voucher       = $transaction->userVouchers->first();
            $userPlan           = strTolower(Auth::user()->plan->name);
            $membershipDiscount = Auth::user()->hasMembership() ? $this->getMembershipDiscount() : 0;
            $restaurant = $user_voucher->voucherRestaurant->restaurant;
            $restaurantImages = $restaurant->restaurantImages();
            // event(new DiningBooking(Auth::user(), $transaction)); // email on checkout

            $currency_rate = 1;
            // dd($currency);
            // if ($currency != 'PHP') {
            //     $currencyRate =  Currency::where('code', $currency)->first();
            //     $currency_rate =  $currencyRate->convert_rate;
            // }
            $masayaServices = new MasayaServices;
            $rate = $masayaServices->convertValue($user_voucher->voucherRestaurant->selling_price,$currency);
            $transaction->unitPrice = $rate;
            $transaction->totalPrice = $rate;
            $transaction->currency = $currency;
            $transaction->save();
            

            return view('dining::client.checkout', [
                'transaction'         => $transaction,
                'user_voucher'        => $user_voucher,
                'voucher_restaurant'  => $user_voucher->voucherRestaurant->latest()->first(),
                'restaurant'          => $user_voucher->voucherRestaurant->restaurant->first(),
                'masaya_points'       => $user_voucher->voucherRestaurant->masaya_points,
                'profile'             => $transaction->user->profile->first(),
                'payment_gateways'    => PaymentGateway::select('gateway', 'active')->get(),
                'payment_methods'     => PaymentMethod::where('active_status', 1)->pluck('method'),
                'user'                => auth()->user(),
                'masayaPurchaseRatio' => $transaction["masayaPurchaseRatio"],
                'membershipDiscount'  => $membershipDiscount,
                'currency' => $currency,
                'restaurant_images' => $restaurantImages,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    private function getMembershipDiscount()
    {
        $membershipSettingPrefix = strtolower(Auth::user()->membership()->latest()->first()->plan->name) . '_discount';
        $generalSetting = GeneralSetting::where('category', 'membership_settings')->first();

        return $generalSetting->payload[$membershipSettingPrefix] ?? 0;
    }

    /**
     * Show the specified resource.
     */
    public function partner()
    {
        $user = Auth::user();

        if (!empty($user)) {
            $restaurant = $user->restaurants->first();

            $data = [
                'id'          => $user->id,
                'name'        => $user->firstName . ' ' . $user->lastName,
                'designation' => $user->role,
                'restaurant'  => $restaurant,
            ];
            $pageType = 'withHeader';

            return view('dining::partner', compact('data', 'pageType'));
        }
    }

    public function getUserVoucher($code)
    {
        if (empty($code)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Voucher code cannot be empty',
            ]);
        }

        $userVoucher = UserVoucher::where('unique_identifier', $code)->first();

        if (! $userVoucher) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Voucher not found',
            ]);
        }

        // Check if voucher can still be used
        if (!$userVoucher->canBeUsed()) {
            return response()->json([
                'status'  => 'error',
                'message' => $userVoucher->is_redeem
                    ? 'Voucher already fully redeemed'
                    : 'Voucher has no remaining uses',
            ]);
        }

        $voucherRestaurantDetails = $userVoucher->voucherRestaurantDetails();

        return response()->json([
            'status'  => 'success',
            'voucher' => $voucherRestaurantDetails,
        ]);
    }

    public function redeemUserVoucher(UserVoucher $userVoucher)
    {
        // Check if voucher is already fully redeemed (old logic for backward compatibility)
        if ($userVoucher->is_redeem) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Voucher already fully redeemed',
            ]);
        }

        // Check if voucher can still be used (new usage-based logic)
        if (!$userVoucher->canBeUsed()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Voucher has no remaining uses',
            ]);
        }

        $user = Auth::user();
        // Use the voucher (increment usage count)
        $wasUsed = $userVoucher->useVoucher();
        if (!$wasUsed) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unable to use voucher - no remaining uses',
            ]);
        }

        // Update processed_by for tracking who processed this usage
        $userVoucher->processed_by = $user->id;
        // If this was the last use, mark as fully redeemed
        if ($userVoucher->remaining_usage <= 0) {
            $userVoucher->is_redeem = true;
        }
        $userVoucher->save();

        // Prepare response message based on remaining usage
        $message = 'Voucher successfully used';
        if ($userVoucher->remaining_usage > 0) {
            $message .= ". {$userVoucher->remaining_usage} uses remaining.";
        } else {
            $message .= ". Voucher is now fully used.";
        }

        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'voucher' => [
                'id' => $userVoucher->id,
                'usage_count' => $userVoucher->usage_count,
                'usage_limit' => $userVoucher->usage_limit,
                'remaining_usage' => $userVoucher->remaining_usage,
                'is_fully_used' => $userVoucher->is_fully_used,
                'is_redeem' => $userVoucher->is_redeem,
            ]
        ]);
    }
}
