<?php

namespace Modules\Coupon\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Coupon\Models\Coupon;

class CouponController extends Controller
{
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
    public function userCoupon()
    {
       return auth()->user()->coupons;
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
