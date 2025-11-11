<?php

namespace Modules\Coupon\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Coupon\Models\Coupon;
use Modules\Coupon\Models\UserCoupon;

class CouponRedeemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('coupon::admin.redemption.index',$data);
    }

    public function exportRedemptionData()
    {
        $couponRedemptions = UserCoupon::with(['user', 'coupon', 'coupon.category'])
            ->where('isRedeemed', 1)
            ->orderByDesc('updated_at')
            ->get();

        if ($couponRedemptions->isEmpty()) {
            return back()->with('error', 'No Coupon Redemptions found to export.');
        }

        $fileName = 'coupon_redemption_list_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $columns = ['SI', 'MEMBER ID', 'MEMBER NAME', 'COUPON NAME', 'VOUCHER CATEGORY', 'REDEMPTION DATE'];

        $callback = function () use ($couponRedemptions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $i = 1;
            foreach ($couponRedemptions as $coupon_redemption) {
                $row = [
                    $i,
                    $coupon_redemption->user->id ?? 'N/A',
                    trim(($coupon_redemption->user->firstName ?? '') . ' ' . ($coupon_redemption->user->lastName ?? '')),
                    $coupon_redemption->coupon->name ?? 'N/A',
                    $coupon_redemption->coupon->category->name ?? 'N/A',
                    $coupon_redemption->updated_at?->format('Y-m-d') ?? 'N/A',
                ];

                fputcsv($file, $row);
                $i++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


}
