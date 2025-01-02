<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\VoucherRequest;
use App\Models\Hotel;
use App\Models\UserRole;
use App\Models\VoucherSale;
use App\Models\VoucherClaimStatus;
class VoucherSalesController extends Controller
{

    public function overviewVoucherSales()
    {
        try {
            $voucherSalesTotalCount = VoucherSale::count();
            $voucherSalesNewCount = VoucherSale::where('created_at','>=',date('Y-m-d 00:00:00'))
                ->where('created_at','<=',date('Y-m-d 23:59:59'))->count();
            $voucherSales = VoucherSale::all();

            return response()->json([
                'message' => 'success', 
                'voucherSalesTotalCount' => $voucherSalesTotalCount,
                'voucherSalesNewCount' => $voucherSalesNewCount,
                'voucherSales' => $voucherSales,
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function overviewVoucherSalesByHotel($id)
    {
        try {
            $voucherSalesTotalCount = VoucherSale::where('hotelId',$id)->count();
            $voucherSalesNewCount = VoucherSale::where('hotelId',$id)->where('created_at','>=',date('Y-m-d 00:00:00'))
                ->where('created_at','<=',date('Y-m-d 23:59:59'))->count();
            $voucherSales = VoucherSale::where('hotelId',$id)->get();

            return response()->json([
                'message' => 'success', 
                'voucherSalesTotalCount' => $voucherSalesTotalCount,
                'voucherSalesNewCount' => $voucherSalesNewCount,
                'voucherSales' => $voucherSales,
            ],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVoucherSales(Request $request)
    {
        try {
            $voucherSales = new VoucherSale([
                'customerId' => $request->input('customerId'),
                'hotelId' => $request->input('hotelId'),
                'voucherId' => $request->input('voucherId'),
                'purchaseDate' => $request->input('purchaseDate'),
                'claimStatusId' => $request->input('claimStatusId'),
                'invoiceId' => $request->input('invoiceId'),
                'quantity' => $request->input('quantity')
            ]);

            $voucherSales->save();
            return response()->json(['message' => 'Voucher Sales Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchCustomerVoucher($id)
    {
        try {
            $voucherSales = VoucherSale::with('voucher.voucherImage')->where('customerId', $id)->orderBy('purchaseDate', 'DESC')->get();

            return response()->json(['voucherSales' => $voucherSales],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelVoucherSales($id)
    {
        try {
            $voucherSales = VoucherSale::with('voucher.voucherImage')->with('customer')->with('user')->with('invoice')->where('hotelId', $id)->orderBy('purchaseDate', 'DESC')->get();

            return response()->json(['voucherSales' => $voucherSales],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchVoucherSales()
    {
        try {
            $voucherSales = VoucherSale::with('voucher.voucherImage')
                            ->with('customer')
                            ->with('user')
                            ->with('invoice')
                            ->orderBy('purchaseDate', 'DESC')
                            ->limit(10)
                            ->get();

            return response()->json(['voucherSales' => $voucherSales],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelAttendeeVoucherSales($id)
    {
        try {
            $claimedStatusId = VoucherClaimStatus::getClaimedStatusId();
            $voucherSales = VoucherSale::with('voucher.voucherImage')
                        ->with('customer')
                        ->with('user')
                        ->with('invoice')
                        ->where('hotelId', $id)
                        ->where('claimStatusId', '!=', $claimedStatusId)
                        ->orderBy('purchaseDate', 'DESC')
                        ->get();

            return response()->json(['voucherSales' => $voucherSales],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function claimVoucherSale($id, Request $request)
    {
        try {
            $claimedStatusId = VoucherClaimStatus::getClaimedStatusId();
            $voucherSale = VoucherSale::find($id);
            $voucherSale->claimStatusId = $claimedStatusId;
            $voucherSale->userId = $request->input('userId');
            $voucherSale->claimedDate = $request->input('claimedDate');

            $voucherSale->save();

            return response()->json(['message' => 'Voucher Claimed!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
