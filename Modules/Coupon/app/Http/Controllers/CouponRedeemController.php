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
        // Fetch data using joins (no Eloquent relations needed)
        $couponRedemptions = \DB::table('coupon_transactions')
            ->select(
                'coupon_transactions.id',
                'users.id as user_id',
                \DB::raw("CONCAT(users.firstName, ' ', users.lastName) as user_name"),
                'coupons.name as coupon_name',
                'coupon_categories.name as category_name',
                \DB::raw('DATE(coupon_transactions.created_at) as redeemed_at'),
                'coupon_transactions.status as redemption_status'
            )
            ->leftJoin('users', 'users.id', '=', 'coupon_transactions.user_id')
            ->leftJoin('coupons', 'coupons.id', '=', 'coupon_transactions.coupon_id')
            ->leftJoin('coupon_categories', 'coupon_categories.id', '=', 'coupons.category_id')
            ->orderByDesc('coupon_transactions.created_at')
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

        $columns = ['SI', 'MEMBER ID', 'MEMBER NAME', 'COUPON NAME', 'VOUCHER CATEGORY', 'REDEMPTION DATE','REDEMPTION STATUS'];

        $callback = function () use ($couponRedemptions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $i = 1;
            foreach ($couponRedemptions as $row) {
                fputcsv($file, [
                    $i,
                    $row->user_id ?? 'N/A',
                    $row->user_name ?? 'N/A',
                    $row->coupon_name ?? 'N/A',
                    $row->category_name ?? 'N/A',
                    $row->redeemed_at ?? 'N/A',
                    $row->redemption_status ?? 'N/A',
                ]);
                $i++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



}
