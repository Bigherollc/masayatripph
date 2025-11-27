<?php

namespace App\Services\Transaction;

use App\Models\Transaction;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionService
{
    public function getTransaction(Request $request,$type = 'Travel Package'){
        $query = Transaction::with('user')->with('transactionStatus');
        $transactionTypeId = TransactionType::where('transactionType', $type)->first()->id;
        $startDate = date('Y-m-d', strtotime($request->get('startDate')));
        $endDate = date('Y-m-d', strtotime($request->get('endDate')));

        if ($type == 'Hotel') {
            $query->whereHas('transactionDeal', function ($deal) use ($transactionTypeId) {
                $deal->where('transactionTypeId', $transactionTypeId);
            })
                ->whereHas('transactionDeal.transactionHotelDetail.room.ratePlan')
                ->with('guestInformation')
                ->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')
                ->with('transactionDeal.transactionHotelDetail.room.ratePlan');

            if (Auth::user()->isHotelAdmin()) {
                $hotelId = Auth::user()->hotelDetails()->hotelId;
                $query->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($hotel) use ($hotelId) {
                    $hotel->where('id', $hotelId);
                });
            }

            if ($request->get('filterBy') == 'bookingDate') {
                $query->where('orderDate', '>=', $startDate)->where('orderDate', '<=', $endDate);
            } elseif ($request->get('filterBy') == 'stayDate') {
                $query->whereHas('transactionDeal.transactionHotelDetail.room', function ($room) use ($startDate, $endDate) {
                    $room->where('date', '>=', $startDate)->where('date', '<=', $endDate);
                });
            }
            // else
            // {
            //     $query->whereHas('transactionDeal.transactionHotelDetail.room', function ($room) use ($startDate, $endDate, $query){
            //         $room->where('date', '>=', $startDate)->where('date', '<=', $endDate);
            //         $query->orWhere('orderDate', '>=', $startDate)->where('orderDate', '<=', $endDate);
            //     });
            // }
        } else {
            $query->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher');
        }

        $transactions = $query->get();
    }
}
