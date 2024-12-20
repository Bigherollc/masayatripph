<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Transaction;
use App\Models\TransactionDeal;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Http\Requests\CartRequest;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function fetchAllCart()
    {
        try {
            $cart = Cart::with('hotel')->with('customer')->with('voucher')->where('status', 1)->get();
            
            return response()->json(['message' => 'success', 'cart' => $cart], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchCart($id)
    {
        try {
            $cart = Cart::with('hotel')->with('customer')->with('voucher.voucherCategory')->where('id', $id)->first();

            return response()->json(['message' => 'success', 'cart' => $cart], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchCustomerCart($id)
    {
        try {
            $cartStatusId = TransactionStatus::cart();
            $query = Transaction::where('transactionStatusId', $cartStatusId)->where('userId', $id)->with('transactionDeal');
            $hotelCart = $query->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')
                                ->with('transactionDeal.transactionHotelDetail.room.discountRate')
                                ->with('transactionDeal.transactionHotelDetail.room.roomType.roomImage', function($subQuery){
                                    $subQuery->where('isPrimary', 1);
                                })->with('transactionDeal.transactionHotelDetail.room.roomType.hotel.hotelFacility', function($subQuery){
                                    $subQuery->where('isHighlight', 1)->with('facility');
                                })->get();
            $tourCart = $query->with('transactionDeal.transactionTravelPackageDetail');

            return response()->json(['message' => 'success', 'hotelCart' => $hotelCart, 'tourCart' => $tourCart], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeCart(CartRequest $request)
    {
        try {
            $checker = Cart::where('hotelId', $request->post('hotelId'))->where('customerId', $request->post('customerId'))->where('voucherId', $request->post('voucherId'))->first();
            if($checker)
            {
                $checker->hotelId = $request->post('hotelId');
                $checker->customerId = $request->post('customerId');
                $checker->voucherId = $request->post('voucherId');
                $checker->status = 1;
                $checker->quantity += 1;
                $checker->save();
            }
            else
            {
                $cart = new Cart([
                    'hotelId' => $request->post('hotelId'),
                    'customerId' => $request->post('customerId'),
                    'voucherId' => $request->post('voucherId'),
                    'quantity' => $request->post('quantity'),
                    'status' => 1,
                ]);
                $cart->save();
            }

            return response()->json(['message' => 'Successfully Added to Cart!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateCart(CartRequest $request)
    {
        try {

            $cart = Cart::find($request->post('id'));
            $cart->hotelId = $request->post('hotelId');
            $cart->customerId = $request->post('customerId');
            $cart->voucherId = $request->post('voucherId');
            $cart->quantity = $request->post('quantity');
            $cart->save();

            return response()->json(['message' => 'Cart Updated!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function deleteCart($id)
    {
        try {

            $cart = Cart::find($id);
            $cart->delete();

            return response()->json(['message' => 'Cart Deleted!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addQuantity($id)
    {
        try {

            $cart = Cart::find($id);
            $cart->quantity += 1;
            $cart->save();

            return response()->json(['message' => 'Cart Updated!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function subQuantity($id)
    {
        try {

            $cart = Cart::find($id);
            $cart->quantity -= 1;
            $cart->save();

            return response()->json(['message' => 'Cart Updated!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateQuantity($id, Request $request)
    {
        try {

            $cart = Cart::find($id);
            $cart->quantity = $request->quantity;
            $cart->save();

            return response()->json(['message' => 'Cart Updated!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateCart($id)
    {
        try {

            $cart = Cart::find($id);
            $cart->status = 0;
            $cart->save();

            return response()->json(['message' => 'Cart Deactivated!'], 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateTransactionNo()
    {
        try {
            $currentYear = date('Y');
            $count = Transaction::with('user')->where('created_at', '>=', $currentYear.'-01-01')->where('created_at', '<=', ($currentYear+1).'-12-31')->get()->count();
            $transactionNo = 'MASAYA-'.$currentYear.'-'.sprintf('%04d', $count+1);

            return $transactionNo;

            // return response()->json($transactionNo, 200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeRoomCart(Request $request)
    {
        try {
            DB::beginTransaction();
            // $transactionNumber = $this->generateTransactionNo();

            $cartStatusId = TransactionStatus::cart();
            $room = Room::where('roomTypeId', $request->post('roomTypeId'))->where('date', $request->post('date'))->first();

            $checker = Transaction::where('userId', $request->post('userId'))->where('transactionStatusId', $cartStatusId)
                                ->whereHas('transactionDeal.transactionHotelDetail', function($query) use ($room){
                                    $query->where('roomId', $room->id);
                                })->with('transactionDeal.transactionHotelDetail')->first();
            if($checker)
            {
                $transactionHotelDetail = TransactionHotelDetail::whereHas('transactionDeal', function($query) use ($checker) {
                    $query->where('transactionId', $checker->id);
                })->first();
                $transactionHotelDetail->count += $request->post('count');
                $transactionHotelDetail->save();
            }
            else
            {
                $transaction = new Transaction([
                    'userId' => $request->post('userId'),
                    // 'transactionNumber' => $transactionNumber,
                    'addedToCart' => date('Y-m-d'),
                    'transactionStatusId' => $cartStatusId,
                    'user' => $request->post('userId'),
                ]);
                $transaction->save();
    
                $transactionTypeId = TransactionType::where('transactionType', 'Hotel')->first()->id;
                $transactionDeal = new TransactionDeal([
                    'transactionId' => $transaction->id,
                    'transactionTypeId' => $transactionTypeId,
                ]);
                $transactionDeal->save();
    
                TransactionHotelDetail::create([
                    'transactionDealsId' => $transactionDeal->id,
                    'roomId' => $room->id,
                    'count' => $request->post('count'),
                ]);
    
            }
            
            DB::commit();

            return response()->json(['message' => 'Added to Cart!'], 200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteRoomCart($id)
    {
        try {
            DB::beginTransaction();
            $transaction = Transaction::find($id);
            $transactionDeal = TransactionDeal::where('transactionId', $id)->first();
            $transactionHotelDetail = TransactionHotelDetail::where('transactionDealsId', $transactionDeal->id)->first();

            $transactionHotelDetail->delete();
            $transactionDeal->delete();
            $transaction->delete();
            DB::commit();
            return response()->json(['message' => 'Deleted to Cart!', 'id' => $id], 200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
