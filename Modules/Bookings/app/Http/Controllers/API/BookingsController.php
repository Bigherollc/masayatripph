<?php

namespace Modules\Bookings\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Modules\Bookings\Transformers\BookingResource;
use Modules\Hotels\Services\BookingService as HotelBookingService;

class BookingsController extends Controller
{
   
    public function bookings(Request $request)
    {

        $booking_id = $request->booking_id;
        $booking_type = $request->booking_type;
        $booking_period = $request->booking_period;
        $booking_status = $request->booking_status;
        if($booking_status == 'upcoming'){
            $statuses = [TransactionStatus::paid()];
        } else if($booking_status == 'completed'){
            $statuses = [TransactionStatus::used(),TransactionStatus::earn()];
        } else if($booking_status == 'cancelled'){
            $statuses = [TransactionStatus::cancelled(),TransactionStatus::cancelledByMasaya()];
        } else {
            $statuses = [TransactionStatus::paid(),TransactionStatus::used(),TransactionStatus::earn(),TransactionStatus::cancelled(),TransactionStatus::cancelledByMasaya()];
        }

        $bookings = Transaction::query()
            ->with([
                'transactionDeal' => function($query) {
                    $query->select('id', 'transactionId', 'transactionTypeId'); // Select necessary fields
                    $query->with([
                        'transactionType:id,transactionType', // Only select necessary fields in transactionType
                        'transactionHotelDetail' => function($query) {
                            $query->with([
                                'hotel:id,hotelName,city,country', // Select necessary hotel columns
                                'room' => function($query) {
                                    $query->select('id', 'roomTypeId');
                                    $query->with([
                                        'roomType:id,type,bedConfiguration,description', // Select necessary hotel columns
                                        'roomType.roomImage'
                                    ]);
                                }
                            ]);
                        },
                        'transactionTravelPackageDetail' => function($query) {
                            $query->select('id', 'transactionDealsId', 'travelPackageId', 'count', 'pax', 'desiredDate');
                            $query->with([
                                'travelPackage' => function($query) {
                                    $query->select('id', 'voucherId', 'merchantId');
                                    $query->with([
                                        'voucher' => function($query) {
                                            $query->select('id', 'city', 'country', 'voucherName', 'description');
                                            $query->with('voucherImage');
                                        }
                                    ]);
                                }
                            ]);
                        }
                    ]);
                }
            ])
            ->where('userId',auth()->user()->id)
            ->whereIn('transactionStatusId',$statuses)
            ->when($booking_id != null, function ($q) use($booking_id) {
                $q->where('transactionNumber', 'LIKE', '%' . $booking_id . '%');
            })
            ->when($booking_period != null && count($booking_period) > 0, function ($q) use($booking_period, $statuses) {

                if(count($booking_period) == 1){
                    $q->whereHas('transactionDeal.transactionHotelDetail', function ($q) use ($booking_period) {
                            $q->whereDate('checkIn', Carbon::parse($booking_period[0])->format('Y-m-d'));
                        })
                        ->orWhereHas('transactionDeal.transactionTravelPackageDetail', function ($q) use ($booking_period) {
                            $q->whereDate('desiredDate', Carbon::parse($booking_period[0])->format('Y-m-d'));
                        });
                } else {
                    $q->whereHas('transactionDeal.transactionHotelDetail', function ($q) use ($booking_period) {
                        $q->whereDate('checkIn', '>=', Carbon::parse($booking_period[0])->format('Y-m-d'))
                            ->whereDate('checkOut', '<=',Carbon::parse($booking_period[1])->format('Y-m-d'));
                    });
                }
                $q->whereIn('transactionStatusId',$statuses);
            })
            ->when($booking_type != 'all', function ($q) use($booking_type) {
                $q->whereHas('transactionDeal', function ($q) use ($booking_type) {
                    $transactionTypeId = $booking_type == 'hotels' ? 1 : 2;
                    $q->where('transactionTypeId', $transactionTypeId);
                });
            })
            ->get();

            return response()->json([
                'bookings' => BookingResource::collection($bookings)
            ], 200);
    }

    public function details($id)
    {

        try {

            $id = Crypt::decryptString($id);

            $details = Transaction::find($id);

            return response()->json(['message' => 'success', 'details' => new BookingResource($details)], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancel(Request $request, $id)
    {
        try {

        
            $id = Crypt::decryptString($id);
            $reason = $request->reason;
            $transaction = Transaction::with(['user','transactionDeal.transactionType'])->find($id);
            if($transaction){
                $type = $transaction->transactionDeal[0]->transactionType->transactionType;
                if($type == 'Hotel'){
                    (new HotelBookingService)->cancel($transaction->load('transactionDeal.transactionHotelDetail'),$reason);
                } else {

                }
            }

            // // update room availability count
            // $dates = [];
            // foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
            //     array_push($dates, $transactionHotelDetail['room']['date']);
            //     $roomType = $transactionHotelDetail['room']['roomType']['type'];
            //     $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
            //     $totalAvailability = $room->availability + $transactionHotelDetail['count'];
            //     // $room->availability -= $transactionHotelDetail['count'];
            //     // $room->save();

            //     // update room availability count
            //     Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
            //         ->update(['availability' => $totalAvailability]);

            //     $checkIn = $transactionHotelDetail['checkIn'];
            //     $checkOut = $transactionHotelDetail['checkOut'];
            //     $count = $transactionHotelDetail['count'];
            //     $hotelName = $transactionHotelDetail['hotel']['hotelName'];
            //     $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
            //     $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
            //     $location = $transactionHotelDetail['hotel']['address'].' '.$transactionHotelDetail['hotel']['city'].', '.$transactionHotelDetail['hotel']['country'];
            //     $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            // }

            // if ($cancellation) {
            //     $daysToCancel = $cancellation->daysToCancel;
            //     $cancellationFee = $cancellation->cancellationFee;
            //     if ($cancellationFee > 0) {
            //         $cancellationCost = $transaction->amountPaid * ($cancellationFee / 100);
            //     } else {
            //         $cancellationCost = 0;
            //     }
            //     $policy = $cancellation->policy;
            // } else {
            //     $daysToCancel = 0;
            //     $cancellationFee = 0;
            //     $cancellationCost = 0;
            //     $policy = 'No Cancellation Policy';
            // }
            // $cancelUntil = date('F j, Y', strtotime('-'.$daysToCancel.'days '.$checkIn));

            // $transaction->transactionStatusId = $cancelled;
            // $transaction->cancelledDate = date('Y-m-d');
            // $transaction->reasonForCancellation = $request->input('reasonForCancellation');
            // $transaction->save();

            // TransactionActionHistory::create([
            //     'transactionId' => $transaction->id,
            //     'userId' => Auth::id(),
            //     'action' => 'Customer Cancelled a Hotel Booking',
            //     'description' => $transaction->transactionNumber.' booking has been cancelled by customer.',
            // ]);

            // DB::commit();

            return response()->json(['message' => 'Successfully Cancelled!', 'transaction' => $transaction], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
