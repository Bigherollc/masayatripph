<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\UserVoucher;
use Illuminate\Support\Facades\Auth;

class DiningController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dining::client.index');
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
