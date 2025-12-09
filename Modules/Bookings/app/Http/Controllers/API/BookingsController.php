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
use Modules\Bookings\Transformers\TransactionBookingresource;
use Modules\Hotels\Services\BookingService as HotelBookingService;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class BookingsController extends Controller
{

    public function bookings(Request $request)
    {
        $booking_id     = $request->booking_id;
        $booking_type   = $request->booking_type;
        $booking_period = $request->booking_period;
        $booking_status = strtolower($request->booking_status);

        // STATUS FILTER
        if ($booking_status == 'upcoming') {
            $statuses = [TransactionStatus::paid()];
        } elseif ($booking_status == 'completed') {
            $statuses = [TransactionStatus::used(), TransactionStatus::earn(), TransactionStatus::paid()];
        } elseif ($booking_status == 'cancelled') {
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

        // MAIN QUERY
        $bookings = Transaction::query()
            ->with([
                'transactionDeal' => function ($query) {
                    $query->select('id', 'transactionId', 'transactionTypeId');

                    $query->with([
                        'transactionType:id,transactionType',
                        'transactionHotelDetail' => function ($query) {
                            $query->with([
                                'hotel:id,hotelName,city,country,checkIn,checkOut,address,latitude,longitude,starRating,contactNumber,email',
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
                            $query->select('id', 'transactionDealsId', 'travelPackageId', 'count', 'pax', 'desiredDate', 'voucherNo');
                            $query->with([
                                'travelPackage' => function ($query) {
                                    $query->select('id', 'voucherId', 'merchantId', 'latitude', 'longitude', 'itinerary', 'accommodation', 'transportation');
                                    $query->with([
                                        'voucher' => function ($query) {
                                            $query->select('id', 'city', 'country', 'voucherName', 'description');
                                            $query->with('voucherImage');
                                        }
                                    ]);
                                }
                            ]);
                        },
                        'transactionDiningDetail' => function ($query) {
                            $query->select('id', 'transactionDealsId', 'voucher_id', 'voucherNo', 'count');
                            $query->with([
                                'voucher' => function ($query) {
                                    $query->select('id', 'restaurant_id', 'name', 'discount_type', 'discount_value', 'description');
                                    $query->with([
                                        'restaurant' => function ($query) {
                                            $query->select('id', 'name', 'city', 'country_id', 'street_address', 'latitude', 'longitude', 'contact_email', 'contact_number', 'image');
                                            $query->with('country:id,name');
                                        }
                                    ]);
                                }
                            ]);
                        }
                    ]);
                },
                'guestInformation',
                'userVouchers.voucherRestaurant.restaurant.country'
            ])

            ->where('userId', auth()->user()->id)
            ->whereIn('transactionStatusId', $statuses)

            // ⭐ SHOW ONLY BOOKINGS WITH (HOTEL OR TOUR OR DINING)
            ->where(function ($q) {
                $q->whereHas('transactionDeal', function ($deal) {
                    $deal->whereHas('transactionHotelDetail')
                        ->orWhereHas('transactionTravelPackageDetail')
                        ->orWhereHas('transactionDiningDetail.voucher');
                });
            })

            // BOOKING NUMBER FILTER
            ->when($booking_id != null, function ($q) use ($booking_id) {
                $q->where('transactionNumber', 'LIKE', '%' . $booking_id . '%');
            }, function ($q) {
                $q->whereNotNull('transactionNumber');
            })

            // DATE FILTER
            ->when($booking_period != null && count($booking_period) > 0, function ($q) use ($booking_period, $statuses) {

                if (count($booking_period) == 1) {
                    $date = Carbon::parse($booking_period[0])->format('Y-m-d');

                    $q->where(function ($query) use ($date) {

                        // HOTEL
                        $query->whereHas('transactionDeal.transactionHotelDetail', function ($h) use ($date) {
                            $h->whereDate('checkIn', $date);
                        })

                            // TOUR
                            ->orWhereHas('transactionDeal.transactionTravelPackageDetail', function ($t) use ($date) {
                                $t->whereDate('desiredDate', $date);
                            })

                            // DINING
                            ->orWhereHas('transactionDeal.transactionDiningDetail', function ($d) use ($date) {
                                $d->whereDate('created_at', $date);
                            })
                            // DINING VOUCHERS
                            ->orWhereHas('userVouchers', function ($v) use ($date) {
                                $v->whereDate('created_at', $date);
                            });
                    });
                } else {
                    $start = Carbon::parse($booking_period[0])->format('Y-m-d');
                    $end   = Carbon::parse($booking_period[1])->format('Y-m-d');

                    $q->where(function ($query) use ($start, $end) {
                        // HOTEL
                        $query->whereHas('transactionDeal.transactionHotelDetail', function ($h) use ($start, $end) {
                            $h->whereDate('checkIn', '>=', $start)
                                ->whereDate('checkOut', '<=', $end);
                        })
                            // TOUR
                            ->orWhereHas('transactionDeal.transactionTravelPackageDetail', function ($t) use ($start, $end) {
                                $t->whereDate('desiredDate', '>=', $start)
                                    ->whereDate('desiredDate', '<=', $end);
                            })
                            // DINING
                            ->orWhereHas('transactionDeal.transactionDiningDetail', function ($d) use ($start, $end) {
                                $d->whereDate('created_at', '>=', $start)
                                    ->whereDate('created_at', '<=', $end);
                            })
                            // DINING VOUCHERS
                            ->orWhereHas('userVouchers', function ($v) use ($start, $end) {
                                $v->whereDate('created_at', '>=', $start)
                                    ->whereDate('created_at', '<=', $end);
                            });
                    });
                }

                $q->whereIn('transactionStatusId', $statuses);
            })

            // TYPE FILTER
            ->when($booking_type == 'all', function ($q) {
                $q->whereHas('transactionDeal', function ($q) {
                    $q->whereIn('transactionTypeId', [1, 2, 4]);
                });
            })

            ->when($booking_type != 'all', function ($q) use ($booking_type) {

                $typeMap = [
                    'hotels' => 1,
                    'tours'  => 2,
                    'dining' => 4
                ];

                if ($booking_type === 'dining') {
                    // For dining, check both transactionDeal AND userVouchers
                    $q->where(function ($query) use ($typeMap) {
                        $query->whereHas('transactionDeal', function ($deal) use ($typeMap) {
                            $deal->where('transactionTypeId', $typeMap['dining']);
                        })
                            ->orWhereHas('userVouchers');
                    });
                } else {
                    $q->whereHas('transactionDeal', function ($deal) use ($booking_type, $typeMap) {
                        $deal->where('transactionTypeId', $typeMap[$booking_type] ?? 1);
                    });
                }
            })

            ->orderBy('created_at', 'desc')
            ->get();

        // Remove any transactions without deal records
        $validBookings = $bookings->filter(function ($booking) {
            return $booking->transactionDeal && $booking->transactionDeal->count() > 0;
        });

        return response()->json([
            'bookings' => TransactionBookingresource::collection($validBookings)
        ], 200);
    }



    public function transactions(Request $request)
    {
        $booking_id      = $request->booking_id;
        $booking_type    = $request->booking_type;
        $booking_period  = $request->booking_period;
        $booking_status  = strtolower($request->booking_status);

        // 🟢 Fetch only MasayaPoints transactions
        $transactions = MasayaPointsTransaction::query()
            ->select([
                'id',
                'user_id',
                'from',
                'to',
                'description',
                'created_at'
            ])
            ->where('user_id', auth()->id())
            ->when($booking_id, function ($q) use ($booking_id) {
                // Extract numeric ID from transaction_id format (e.g., "MP-00000123" -> 123)
                $numericId = preg_replace('/\D/', '', $booking_id); // Remove non-digits
                if ($numericId) {
                    $q->where('id', (int) $numericId);
                }
            })
            ->when($booking_period && count($booking_period) > 0, function ($q) use ($booking_period) {
                if (count($booking_period) == 1) {
                    $date = Carbon::parse($booking_period[0])->format('Y-m-d');
                    $q->whereDate('created_at', $date);
                } else {
                    $q->whereDate('created_at', '>=', Carbon::parse($booking_period[0]))
                        ->whereDate('created_at', '<=', Carbon::parse($booking_period[1]));
                }
            })
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($transaction) {
                // Determine transaction type and amount
                $isDeduction = $transaction->from > $transaction->to;
                $amount = abs($transaction->to - $transaction->from);

                // Format description for better readability
                $description = $transaction->description;
                // Replace post #{id} with post title if exists in description
                $description = preg_replace('/post #(\d+)/', 'post', $description);

                return (object) [
                    'id' => $transaction->id,
                    'transaction_id' => 'MP-' . str_pad($transaction->id, 8, '0', STR_PAD_LEFT),
                    'amount' => $amount,
                    'transactionStatusId' => null,
                    'created_at' => $transaction->created_at,
                    'is_masaya_points' => true,
                    'from' => $transaction->from,
                    'to' => $transaction->to,
                    'type' => $isDeduction ? 'deduction' : 'addition',
                    'status' => 'Completed',
                    'description' => $description,
                ];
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

            return response()->json(['message' => 'success', 'details' => new TransactionBookingresource($details)], 200);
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
