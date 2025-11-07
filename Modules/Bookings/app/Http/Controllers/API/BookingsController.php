<?php

namespace Modules\Bookings\Http\Controllers\API;

use App\Helpers\TimezoneHelper;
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

        if ($booking_status == 'upcoming') {
            $statuses = [TransactionStatus::paid()];
        } else if ($booking_status == 'completed') {
            $statuses = [TransactionStatus::used(), TransactionStatus::earn()];
        } else if ($booking_status == 'cancelled') {
            $statuses = [TransactionStatus::cancelled(), TransactionStatus::cancelledByMasaya()];
        } else {
            $statuses = [TransactionStatus::paid(), TransactionStatus::used(), TransactionStatus::earn(), TransactionStatus::cancelled(), TransactionStatus::cancelledByMasaya()];
        }

        $bookings = Transaction::query()
            ->with([
                'transactionDeal' => function ($query) {
                    $query->select('id', 'transactionId', 'transactionTypeId');
                    $query->with([
                        'transactionType:id,transactionType',
                        'transactionHotelDetail' => function ($query) {
                            $query->with([
                                'hotel:id,hotelName,city,country,checkIn,checkOut',
                                'room' => function ($query) {
                                    $query->select('id', 'roomTypeId');
                                    $query->with([
                                        'roomType:id,type,bedConfiguration,description',
                                        'roomType.roomImage'
                                    ]);
                                }
                            ]);
                        },
                        'transactionTravelPackageDetail' => function ($query) {
                            $query->select('id', 'transactionDealsId', 'travelPackageId', 'count', 'pax', 'desiredDate');
                            $query->with([
                                'travelPackage' => function ($query) {
                                    $query->select('id', 'voucherId', 'merchantId');
                                    $query->with([
                                        'voucher' => function ($query) {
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
            ->where('userId', auth()->user()->id)
            ->whereIn('transactionStatusId', $statuses)
            ->whereHas('transactionDeal') // Ensure transaction has deals
            ->when($booking_id != null, function ($q) use ($booking_id) {
                $q->where('transactionNumber', 'LIKE', '%' . $booking_id . '%');
            }, function ($q) {
                $q->whereNotNull('transactionNumber');
            })
            ->when($booking_period != null && count($booking_period) > 0, function ($q) use ($booking_period, $statuses) {
                if (count($booking_period) == 1) {
                    $q->whereHas('transactionDeal.transactionHotelDetail', function ($q) use ($booking_period) {
                        $q->whereDate('checkIn', Carbon::parse($booking_period[0])->format('Y-m-d'));
                    })
                        ->orWhereHas('transactionDeal.transactionTravelPackageDetail', function ($q) use ($booking_period) {
                            $q->whereDate('desiredDate', Carbon::parse($booking_period[0])->format('Y-m-d'));
                        });
                } else {
                    $q->whereHas('transactionDeal.transactionHotelDetail', function ($q) use ($booking_period) {
                        $q->whereDate('checkIn', '>=', Carbon::parse($booking_period[0])->format('Y-m-d'))
                            ->whereDate('checkOut', '<=', Carbon::parse($booking_period[1])->format('Y-m-d'));
                    });
                }
                $q->whereIn('transactionStatusId', $statuses);
            })
            ->when($booking_type == 'all', function ($q) {
                $q->whereHas('transactionDeal', function ($q) {
                    $q->whereIn('transactionTypeId', [1, 2]);
                });
            })
            ->when($booking_type != 'all', function ($q) use ($booking_type) {
                $q->whereHas('transactionDeal', function ($q) use ($booking_type) {
                    $transactionTypeId = $booking_type == 'hotels' ? 1 : 2;
                    $q->where('transactionTypeId', $transactionTypeId);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Filter out transactions without transactionDeal to prevent errors
        $validBookings = $bookings->filter(function ($booking) {
            return $booking->transactionDeal && $booking->transactionDeal->count() > 0;
        });

        return response()->json([
            'bookings' => BookingResource::collection($validBookings)
        ], 200);
    }

    public function transactions(Request $request)
    {
        $booking_id      = $request->booking_id;
        $booking_type    = $request->booking_type;
        $booking_period  = $request->booking_period;
        $booking_status  = strtolower($request->booking_status);

        // 🟢 1. Define filter statuses
        if ($booking_status == 'completed') {
            $statuses = [TransactionStatus::used(), TransactionStatus::earn(),TransactionStatus::paid()];
        } else if ($booking_status == 'cancelled') {
            $statuses = [TransactionStatus::cancelled(), TransactionStatus::cancelledByMasaya()];
        } else {
            $statuses = [
                TransactionStatus::paid(),
                TransactionStatus::used(),
                TransactionStatus::earn(),
                TransactionStatus::cancelled(),
                TransactionStatus::cancelledByMasaya()
            ];
        }

        // 🟢 2. Fetch transactions
        $transactions = Transaction::query()
            ->select([
                'id',
                'transactionNumber as transaction_id',
                'totalPrice as amount',
                'transactionStatusId',
                'created_at'
            ])
            ->with([
                'transactionDeal.transactionHotelDetail.hotel:id,hotelName',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher:id,voucherName',
            ])
            ->where('userId', auth()->id())
            ->whereIn('transactionStatusId', $statuses)
            ->when($booking_id, fn($q) => $q->where('transactionNumber', 'LIKE', "%{$booking_id}%"))
            ->when($booking_period && count($booking_period) > 0, function ($q) use ($booking_period) {
                if (count($booking_period) == 1) {
                    $date = Carbon::parse($booking_period[0])->format('Y-m-d');
                    $q->where(function ($qq) use ($date) {
                        $qq->whereHas('transactionDeal.transactionHotelDetail', fn($h) => $h->whereDate('checkIn', $date))
                            ->orWhereHas('transactionDeal.transactionTravelPackageDetail', fn($t) => $t->whereDate('desiredDate', $date));
                    });
                } else {
                    $q->whereHas('transactionDeal.transactionHotelDetail', function ($qq) use ($booking_period) {
                        $qq->whereDate('checkIn', '>=', Carbon::parse($booking_period[0]))
                            ->whereDate('checkOut', '<=', Carbon::parse($booking_period[1]));
                    });
                }
            })
            ->when($booking_type === 'all', fn($q) =>
                $q->whereHas('transactionDeal', fn($qq) => $qq->whereIn('transactionTypeId', [1, 2, 3]))
            )
            ->when($booking_type !== 'all', function ($q) use ($booking_type) {
                return $q->whereHas('transactionDeal', function ($qq) use ($booking_type) {
                    $typeMap = [
                        'hotels' => 1,
                        'tours' => 2,
                        'dining' => 3,
                    ];
                    $qq->where('transactionTypeId', $typeMap[$booking_type] ?? 1);
                });
            })
            ->orderByDesc('created_at')
            ->get();

        // 🟢 3. Map additional fields (status + description)
        $transactions = $transactions->map(function ($t) {
            $deal = $t->transactionDeal->first(); // ✅ Fix: avoid collection issue
            $now = Carbon::now();
            $completionTime = Carbon::today()->setTime(12, 0, 0);

            // 🔹 Description + Type Logic
            if ($deal) {
                switch ($deal->transactionTypeId) {
                    case 1:
                        $hotelName = optional($deal->transactionHotelDetail->first()->hotel)->hotelName;
                        $t->description = $hotelName
                            ? "Hotel Transaction - {$hotelName}"
                            : "Hotel Transaction";
                        break;
                    case 2:
                        $voucherName = optional(optional($deal->transactionTravelPackageDetail->first())->travelPackage->voucher)->voucherName;
                        $t->description = $voucherName
                            ? "Tour Transaction - {$voucherName}"
                            : "Tour Transaction";
                        break;
                    case 3:
                        $t->description = "Dining Transaction";
                        break;
                    default:
                        $t->description = "Other Transaction";
                        break;
                }
            } else {
                $t->description = "Transaction";
            }

            // 🔹 Status Logic Inline
            $statusId = $t->transactionStatusId;

            if (in_array($statusId, [TransactionStatus::cancelled(), TransactionStatus::cancelledByMasaya()])) {
                $t->status = 'Cancelled';
            } elseif (in_array($statusId, [TransactionStatus::used(), TransactionStatus::earn()])) {
                $t->status = 'Completed';
            } elseif ($statusId == TransactionStatus::paid()) {
                // Determine based on date
                if ($deal) {
                    if ($deal->transactionTypeId == 1) { // Hotel
                        $checkIn = optional($deal->transactionHotelDetail->first())->checkIn;
                        if ($checkIn && Carbon::parse($checkIn)->isPast()) {
                            $t->status = 'Completed';
                        } else {
                            $t->status = 'Upcoming';
                        }
                    } elseif ($deal->transactionTypeId == 2) { // Tour
                        $desiredDate = optional($deal->transactionTravelPackageDetail->first())->desiredDate;
                        if ($desiredDate) {
                            $date = Carbon::parse($desiredDate);
                            if ($date->isPast() || ($date->isToday() && $now->greaterThanOrEqualTo($completionTime))) {
                                $t->status = 'Completed';
                            } else {
                                $t->status = 'Upcoming';
                            }
                        } else {
                            $t->status = 'Upcoming';
                        }
                    } elseif ($deal->transactionTypeId == 3) { // Dining
                        $t->status = 'Completed'; // dining instantly completed
                    } else {
                        $t->status = 'Upcoming';
                    }
                } else {
                    $t->status = 'Upcoming';
                }
            } else {
                $t->status = 'Upcoming';
            }

            return $t;
        });

        return response()->json([
            'transactions' => $transactions
        ]);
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
            $transaction = Transaction::with(['user', 'transactionDeal.transactionType'])->find($id);

            if ($transaction && $transaction->transactionDeal && $transaction->transactionDeal->count() > 0) {
                $type = $transaction->transactionDeal[0]->transactionType->transactionType;
                if ($type == 'Hotel') {
                    (new HotelBookingService)->cancel($transaction->load('transactionDeal.transactionHotelDetail'), $reason);
                } else {
                    // Handle other types
                }
            } else {
                return response()->json(['error' => 'Transaction or transaction deals not found'], 404);
            }

            return response()->json(['message' => 'Successfully Cancelled!', 'transaction' => $transaction], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
