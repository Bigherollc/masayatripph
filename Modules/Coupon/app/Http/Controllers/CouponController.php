<?php

namespace Modules\Coupon\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Coupon\Models\Coupon;

class CouponController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['permission:coupons list,admin'])->only(['index','couponsAndDeals']);
        // $this->middleware(['permission:coupons create,admin'])->only(['create', 'store', 'show', 'userCoupon']);
        // $this->middleware(['permission:coupons update,admin'])->only(['edit', 'update']);
        // $this->middleware(['permission:coupons delete,admin'])->only('destroy');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('coupon::admin.index',$data);
    }
    public function userCoupon(Request $request)
    {
        $bookingType = $request->query('booking_type');
        
        $query = auth()->user()->coupons();
        
        // Filter by booking type if provided and not 'all'
        if ($bookingType && $bookingType !== 'all') {
            $query->where(function ($q) use ($bookingType) {
                // Check if products contains the specific booking type
                $q->whereJsonContains('products', $bookingType)
                  // Or if products is null (applicable to all)
                  ->orWhereNull('products')
                  // Or if products is an empty array (applicable to all)
                  ->orWhereRaw('JSON_LENGTH(products) = 0');
            });
        }
        
        return $query->get();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('coupon::admin.create',$data);
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('coupon::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'coupon' => Coupon::find($id)
        ];
        return view('coupon::admin.edit',$data);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        //
    }

    public function couponsAndDeals()
    {
        return view('coupon::index');
    }

}
