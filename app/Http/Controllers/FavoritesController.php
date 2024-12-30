<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Http\Requests\FavoriteRequest;

class FavoritesController extends Controller
{
    public function fetchAllFavorites()
    {
        try {
            $favorite = Favorite::with('hotel')->with('customer')->with('voucher')->get();

            return response()->json(['message' => 'success', 'favorite' => $favorite], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchCustomerFavorite($id)
    {
        try {
            $favorite = Favorite::with('hotel')->with('customer')->with('voucher.voucherImage')->with('voucher.voucherCategory')->where('customerId', $id)->get();

            return response()->json(['message' => 'success', 'favorite' => $favorite], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeFavorite(FavoriteRequest $request)
    {
        try {
            $checker = Favorite::where('voucherId', $request->input('voucherId'))->where('hotelId', $request->input('hotelId'))->where('customerId', $request->input('customerId'))->first();
            if($checker==null)
            {
                $favorite = new Favorite([
                    'hotelId' => $request->input('hotelId'),
                    'customerId' => $request->input('customerId'),
                    'voucherId' => $request->input('voucherId'),
                    'status' => 1,
                ]);
                $favorite->save();

                return response()->json(['message' => 'Successfully Added to Favorites!'], 200);
            }
            else
            {
                return response()->json(['message' => 'Voucher Already Exists!'], 200);
            }
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateFavorite(FavoriteRequest $request)
    {
        try {

            $favorite = Favorite::find($request->input('id'));
            $favorite->hotelId = $request->input('hotelId');
            $favorite->customerId = $request->input('customerId');
            $favorite->voucherId = $request->input('voucherId');
            $favorite->save();

            return response()->json(['message' => 'Favorites Updated!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function deleteFavorite($id)
    {
        try {

            $favorite = Favorite::find($id);
            $favorite->delete();

            return response()->json(['message' => 'Favorite Deleted!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
