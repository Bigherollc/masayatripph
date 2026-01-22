<?php

namespace Modules\Checkout\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\Hotel\AdminCancellation;
use App\Mail\Hotel\AdminCustomerCancellation;
use App\Mail\Hotel\CustomerCancellation;
use App\Mail\Hotel\HotelCancellation;
use App\Models\CancellationPolicy;
use App\Models\CouponTransaction;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionDiningDetails;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use App\Models\User;
use App\Models\TransactionTransportationDetail;
use App\Services\BookingService;
use App\Services\MasayaPointService;
use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Modules\Checkout\Services\AirwallexService;
use Modules\Coupon\Models\UserCoupon;
use Modules\Dining\Emails\VoucherMail;
use Modules\EmailTemplates\Emails\DynamicEmail;
use Modules\EmailTemplates\Events\DiningBooking;
use Modules\EmailTemplates\Events\HotelBooking;
use Modules\EmailTemplates\Events\TourBooking;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\Preference\Models\Currency;
use Modules\Hotels\Services\BookingService as HotelBookingService;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaction = Transaction::find(3);
        $cancellationPolicy = null;
        if ($transaction && $transaction->hotelId) {
            $cancellationPolicy = CancellationPolicy::where('hotelId', $transaction->hotelId)->first();
        }
        return view('checkout::index', compact('cancellationPolicy', 'transaction'));
    }

    public function handleAirwallex(Request $request)
    {
        $payload = $request->all();
        $eventType = $payload['type'] ?? null;

        // You may also validate the signature here
        // $signature = $request->header('x-airwallex-signature');

        if ($eventType === 'payment_intent.succeeded') {
            $intent = $payload['data']['object'];

            // Metadata you attached when creating intent
            $transactionId = $intent['metadata']['transaction_id'] ?? null;

            if ($transactionId) {
                $transaction = Transaction::find($transactionId);

                if ($transaction && $transaction->transactionStatusId !== 3) {
                    $transaction->transactionStatusId = 3;
                    $transaction->save();

                    // ✅ Credit Masaya points
                    $user = $transaction->user;

                    // Update transaction with actual paid amount from intent
                    if (isset($intent['amount']) && isset($intent['currency'])) {
                        $transaction->amountPaid = $intent['amount'];
                        $transaction->currency = $intent['currency'];
                        $transaction->save();
                    }

                    // Update voucher status to confirmed
                    if ($transaction->userVouchers->isNotEmpty()) {
                        foreach ($transaction->userVouchers as $userVoucher) {
                            $userVoucher->update(['status' => 'confirmed']);
                        }
                    }

                    $currency = $transaction->currency ?? 'PHP';

                    // Check if points already credited
                    if (!$transaction->accumulatedMasayaPoints) {
                        $pointsCredited = 0;

                        if ($currency === 'USD') {
                            $pointsCredited = (int) $transaction->amountPaid;
                        } else {
                            $amountInPhp = $transaction->amountPaid;
                            $phpData = Currency::where('code', 'PHP')->first();

                            if ($currency !== 'PHP') {
                                $currencyData = Currency::where('code', $currency)->first();
                                if ($currencyData && $phpData && $currencyData->convert_rate > 0) {
                                    $amountInUsd = $transaction->amountPaid / $currencyData->convert_rate;
                                    $amountInPhp = $amountInUsd * $phpData->convert_rate;
                                }
                            }

                            if ($phpData && $phpData->currency_ratio > 0) {
                                $pointsCredited = (int)($amountInPhp / $phpData->currency_ratio);
                            }
                        }

                        if ($pointsCredited > 0) {
                            MasayaPointService::setPoints($user, $pointsCredited);

                            // Mark points as credited
                            $transaction->accumulatedMasayaPoints = $pointsCredited;
                            $transaction->save();
                        }
                    }

                    // Optionally log it in a points ledger table
                    // $user->transactions()->create([...]);
                }
            }
        }

        if ($eventType === 'payment_intent.failed') {
            $intent = $payload['data']['object'];
            $transactionId = $intent['metadata']['transaction_id'] ?? null;

            if ($transactionId) {
                $transaction = Transaction::find($transactionId);
                if ($transaction) {
                    $transaction->transactionStatusId = 4;
                    $transaction->save();
                }
            }
        }

        // Always return 200 so Airwallex knows you received the event
        return response()->json(['received' => true]);
    }

    public function createIntent(Request $request, AirwallexService $airwallexService, HotelBookingService $hotelBookingService)
    {
        $merchantOrderId = $request['merchantOrderId'];
        $transactionId = $request['transactionId'];

        $transaction = null;
        if ($transactionId) {
            $transaction = Transaction::with('transactionDeal')->find($transactionId);
        }

        if (!$transaction) {
            $transaction = Transaction::where('transactionNumber', $merchantOrderId)
                ->orWhere('id', $merchantOrderId)
                ->with('transactionDeal')
                ->first();
        }

        if ($transaction) {

            $deal = $transaction->transactionDeal->first();
            if ($deal && $deal->transactionTypeId == 1) {

                if (!$hotelBookingService->checkAvailability($transaction)) {
                    return response()->json([
                        'error'   => true,
                        'message' => 'No room available. Please try another date.'
                    ], 400);
                }
            }
        }

        return $airwallexService->createPaymentIntent(
            $request['amount'],
            $request['currency'],
            $request['merchantOrderId'],
            $request['orderId'],
            $request['returnUrl'],
        );
    }

    public function payWithMasaya($id, Request $request, HotelBookingService $hotelBookingService)
    {

        try {
            $transaction = Transaction::with(['userVouchers', 'userVouchers.voucherRestaurant', 'transactionDeal'])->where('id', $id)->first();

            if (!$transaction) {
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            if ($transaction->transactionStatusId == TransactionStatus::paid()) {
                return response()->json([
                    'message' => 'This order has already been paid.'
                ], 400);
            }

            $deal = $transaction->transactionDeal->first();
            // Check if it's a valid hotel transaction (TypeId 1)
            if ($deal && $deal->transactionTypeId == 1) {
                if (!$hotelBookingService->checkAvailability($transaction)) {
                    return response()->json([
                        'message' => 'No room available. Please try another date.'
                    ], 400);
                }
            }

            // Check if it's a valid Transportation transaction
            $transportationType = TransactionType::where('transactionType', 'Transportation')->first();
            if ($deal && $transportationType && $deal->transactionTypeId == $transportationType->id) {
                $details = TransactionTransportationDetail::where('transactionDealsId', $deal->id)->first();
                if ($details && $details->transportation->voucher->quantity < $details->count) {
                    return response()->json([
                        'message' => 'Not enough seats available.'
                    ], 400);
                }
            }

            if (MasayaPointService::deductPoints(auth()->user(), (int)$request['amount'])) {

                $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
                $transaction->transactionStatusId = $status->id;
                $transaction->transactionNumber = $this->generateTransactionNo($transaction->transactionDeal->first()->transactionTypeId);
                $transaction->paymentMethod = \App\Enums\TransactionPaymentMethods::MASAYA_POINTS->value;
                $transaction->amountPaid = $request['amount'];
                $transaction->orderDate = Carbon::now();
                $transaction->save();

                // Update voucher status to confirmed
                if ($transaction->userVouchers->isNotEmpty()) {
                    foreach ($transaction->userVouchers as $userVoucher) {
                        $userVoucher->update(['status' => 'confirmed']);
                    }
                }

                $deals = TransactionDeal::where('transactionId', $transaction->id)->first();

                try {
                    if ($transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
                        // $transaction->userVouchers->first()->voucherRestaurant->name
                        TransactionDiningDetails::create([
                            'transactionDealsId' => $deals->id,
                            'voucher_id' => $transaction->userVouchers->first()->voucher_restaurant_id,
                            'voucherNo' => $transaction->userVouchers->first()->voucherRestaurant->unique,
                            'count' => 1,
                        ]);

                        // Prepare data for DynamicEmail
                        $userVoucher = $transaction->userVouchers->first();
                        $voucherRestaurant = $userVoucher->voucherRestaurant;
                        $restaurant = $voucherRestaurant->restaurant;

                        // Generate QR code URL
                        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($userVoucher->unique_identifier);

                        $emailData = [
                            'restaurant_name'    => $restaurant->name ?? 'N/A',
                            'first_name'         => $transaction->user->firstName ?? '',
                            'last_name'          => $transaction->user->lastName ?? '',
                            'transaction_id'     => $transaction->transactionNumber,
                            'transaction_number' => $transaction->transactionNumber,
                            'amount_paid'         => number_format($request['amount'], 2),   // was amount_paid
                            'total_amount_paid' => number_format($request['amount'], 2), // for 
                            'currency_code'           => 'Points',
                            'currency'           => 'Points',
                            'payment_method'      => 'Masaya Points',                        // or keep payment_method and adjust map
                            'paymentMethod'     => 'Masaya Points',
                            'qr_code'            => $qrCodeUrl,
                            'special_requests'   => $transaction->specialRequest ?? '',
                            'voucher_id'         => $userVoucher->unique_identifier,
                            'voucher_name'       => $voucherRestaurant->name ?? 'N/A',
                            'reservation_date'   => $userVoucher->reservation_date ?? date('F j, Y'), // was reservationDate
                            'reservation_time'   => $userVoucher->reservation_time ?? date('g:i A'),  // was reservationTime
                        ];

                        // Dispatch DiningBooking event instead of sending email directly
                        event(new DiningBooking($transaction->user, $transaction, $emailData));
                    }
                } catch (\Exception $th) {
                    \Log::error("Error in payWithMasaya: " . $th->getMessage());
                }

                $paidTransactions = Transaction::where('userId', auth()->user()->id)
                    ->where('transactionStatusId', $status->id)
                    ->count();

                if ($paidTransactions === 1) {
                    $settings = MasayaPointsSetting::find(1);

                    if ($settings) {
                        MasayaPointService::setPoints(auth()->user(), $settings->first_purchase_reward, "First Purchase Reward");
                    }
                }

                if ($deals && $deals->transactionTypeId === 2) {
                    return response()->json(['message' => 'Success'], 200);
                } elseif ($deals && $transportationType && $deals->transactionTypeId == $transportationType->id) {

                    $details = TransactionTransportationDetail::where('transactionDealsId', $deals->id)->first();
                    if ($details) {
                        $details->transportation->voucher->decrement('quantity', $details->count);
                    }

                    TransactionActionHistory::create([
                        'transactionId' => $transaction->id,
                        'userId' => $transaction->userId,
                        'action' => 'Paid Transportation Voucher',
                        'description' => $transaction->transactionNumber . ' booking has been confirmed and paid via Masaya Points.',
                    ]);

                    return response()->json(['message' => 'Success'], 200);
                } else {
                    return $this->success($id);
                }
            } else {
                return response()->json([
                    'message' => 'Insufficient Masaya Points'
                ], 402);
            }
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'An error occurred',
                'error' => $exception->getMessage()
            ], 500);
        }
    }
    public function updateIntent(Request $request, $id, AirwallexService $airwallexService)
    {
        return $airwallexService->updatePaymentIntent(
            $id,
            $request['amount'],
            $request['metadata'],
            $request['returnUrl'],
        );
    }
    public function getIntent($id, AirwallexService $airwallexService)
    {
        return $airwallexService->retrievePaymentIntent($id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function paymentSuccess($id, AirwallexService $airwallexService, HotelBookingService $hotelBookingService)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionType')->find($id);

            if (!$transaction) {
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            if ($transaction->transactionStatusId == TransactionStatus::paid()) {
                return response()->json([
                    'message' => 'This order has already been paid.'
                ], 400);
            }

            $deal = $transaction->transactionDeal->first();
            // Check if it's a valid hotel transaction (TypeId 1)
            if ($deal && $deal->transactionTypeId == 1) {
                if (!$hotelBookingService->checkAvailability($transaction)) {

                    return redirect()->back()->with('error', 'No room available. Please try another date.');
                }
            }

            if ($transaction->transactionStatusId !== 4) {
                $intent = $airwallexService->retrievePaymentIntent($transaction->intentId);

                $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();

                $alreadyPaid = $transaction->transactionStatusId === $status->id;

                $transaction->transactionStatusId = $status->id;
                $transaction->transactionNumber = $this->generateTransactionNo($deal->transactionTypeId);
                $transaction->paymentMethod = $intent['latest_payment_attempt']['payment_method']['type'];
                $transaction->currency = $intent['currency'];
                $transaction->amountPaid = $intent['amount'];
                $transaction->save();

                // Update voucher status to confirmed
                $transaction->load('userVouchers');
                if ($transaction->userVouchers->isNotEmpty()) {
                    foreach ($transaction->userVouchers as $userVoucher) {
                        $userVoucher->update(['status' => 'confirmed']);
                    }
                }

                if (!$alreadyPaid) {
                    $transactionId = $transaction->id;

                    // Use transaction lock
                    DB::transaction(function () use ($transactionId) {
                        $lockedTransaction = Transaction::lockForUpdate()->find($transactionId);

                        $currency = $lockedTransaction->currency ?? 'PHP';

                        // Check again inside the lock if points were already credited
                        if (!$lockedTransaction->accumulatedMasayaPoints) {
                            $pointsCredited = 0;

                            if ($currency === 'USD') {
                                $pointsCredited = (int) $lockedTransaction->amountPaid;
                            } else {
                                $amountInPhp = $lockedTransaction->amountPaid;
                                $phpData = Currency::where('code', 'PHP')->first();

                                if ($currency !== 'PHP') {
                                    $currencyData = Currency::where('code', $currency)->first();
                                    if ($currencyData && $phpData && $currencyData->convert_rate > 0) {
                                        $amountInUsd = $lockedTransaction->amountPaid / $currencyData->convert_rate;
                                        $amountInPhp = $amountInUsd * $phpData->convert_rate;
                                    }
                                }

                                if ($phpData && $phpData->currency_ratio > 0) {
                                    $pointsCredited = (int)($amountInPhp / $phpData->currency_ratio);
                                }
                            }

                            if ($pointsCredited > 0) {
                                try {
                                    MasayaPointService::setPoints($lockedTransaction->user, $pointsCredited);

                                    // Mark points as credited
                                    $lockedTransaction->accumulatedMasayaPoints = $pointsCredited;
                                    $lockedTransaction->save();
                                } catch (\Throwable $e) {
                                    Log::error('Error while crediting points in paymentSuccess', [
                                        'error' => $e->getMessage(),
                                        'userId' => $lockedTransaction->userId ?? null,
                                    ]);
                                }
                            }
                        }
                    });
                }


                if (isset($intent['metadata'])) {
                    $metaCoupon = json_decode($intent['metadata']['coupon'], true);
                    $couponId = $metaCoupon['id'];
                    $coupon = UserCoupon::where('coupon_id', $couponId)
                        ->where('user_id', Auth::id())
                        ->first();

                    \Log::warning('Coupon lookup', [
                        'user_id' => Auth::id(),
                        'metadata_coupon_id' => $intent['metadata']['coupon'],
                        'coupon_found' => $coupon ? true : false,
                        'coupon_record' => $coupon, // full model
                    ]);
                    if ($coupon) {
                        $coupon->update([
                            'isRedeemed' => true
                        ]);

                        try {

                            $existingTransaction = CouponTransaction::where('user_coupon_id', $coupon->id)->first();

                            if ($existingTransaction) {
                                $existingTransaction->update([
                                    'status' => 'redeemed',
                                ]);
                            } else {
                                CouponTransaction::create([
                                    'user_id' => Auth::id(),
                                    'coupon_id' => $coupon->coupon_id,
                                    'user_coupon_id' => $coupon->id,
                                    'status' => 'redeemed',
                                ]);
                            }
                        } catch (\Throwable $th) {
                            \Log::error('CouponTransaction error: ' . $th->getMessage());
                        }
                    } else {
                        \Log::warning('Coupon not found for user ' . Auth::id());
                    }
                }

                try {
                    if ($transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
                        // Load necessary relationships
                        $transaction->load(['userVouchers.voucherRestaurant.restaurant', 'user']);

                        $userVoucher = $transaction->userVouchers->first();
                        $voucherRestaurant = $userVoucher->voucherRestaurant;
                        $restaurant = $voucherRestaurant->restaurant;

                        // Generate QR code URL
                        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($userVoucher->unique_identifier);

                        $emailData = [
                            'restaurant_name'    => $restaurant->name ?? 'N/A',
                            'first_name'         => $transaction->user->firstName ?? '',
                            'last_name'          => $transaction->user->lastName ?? '',
                            'transaction_id'     => $transaction->transactionNumber,
                            'transaction_number' => $transaction->transactionNumber,
                            'amount_paid'         => number_format($intent['amount'], 2),   // was amount_paid
                            'total_amount_paid' => number_format($intent['amount'], 2), // for 
                            'currency_code'           => $intent['currency'],
                            'currency'           => $intent['currency'],
                            'payment_method'      => $intent['latest_payment_attempt']['payment_method']['type'],                        // or keep payment_method and adjust map
                            'paymentMethod'     => $intent['latest_payment_attempt']['payment_method']['type'],
                            'qr_code'            => $qrCodeUrl,
                            'special_requests'   => $transaction->specialRequest ?? '',
                            'voucher_id'         => $userVoucher->unique_identifier,
                            'voucher_name'       => $voucherRestaurant->name ?? 'N/A',
                            'reservation_date'   => $userVoucher->reservation_date ?? date('F j, Y'), // was reservationDate
                            'reservation_time'   => $userVoucher->reservation_time ?? date('g:i A'),  // was reservationTime
                        ];

                        // Dispatch DiningBooking event instead of sending email directly
                        event(new DiningBooking($transaction->user, $transaction, $emailData));
                    }
                } catch (\Exception $th) {
                    //throw $th;
                }
            } else {
                return redirect('/');
            }

            return $this->success($transaction->id);
        } catch (\Exception $exception) {
            throw $exception;
        }
    }
    public function generateTransactionNo($transactionTypeId)
    {
        try {
            $paid = TransactionStatus::paid();
            $currentYear = date('Y');
            $count = Transaction::where('transactionNumber', '!=', null)->count();
            $transactionNo = 'MASAYA-' . $currentYear . '-' . sprintf('%04d', $count + 1);
            if ($transactionTypeId == 1) {
                $transactionNo = 'HTL-' . $currentYear . '-' . sprintf('%04d', $count + 1);
            } elseif ($transactionTypeId == 2) {
                $transactionNo = 'TOR-' . $currentYear . '-' . sprintf('%04d', $count + 1);
            } elseif ($transactionTypeId == 3) {
                $transactionNo = 'TRN-' . $currentYear . '-' . sprintf('%04d', $count + 1);
            } elseif ($transactionTypeId == 4) {
                $transactionNo = 'DIN-' . $currentYear . '-' . sprintf('%04d', $count + 1);
            }

            // return $transactionNo;
            return $transactionNo;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function payWithMasayaPoint($id)
    {

        return $this->success($id);
    }

    public function success($transactionId = null)
    {
        $transaction = Transaction::query()
            ->leftJoin('transactionDeals', 'transactions.id', '=', 'transactionDeals.transactionId')
            ->leftJoin('transactionTypes', 'transactionTypes.id', '=', 'transactionDeals.transactionTypeId')
            ->leftJoin('transactionTravelPackageDetails', 'transactionTravelPackageDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('travelPackages', 'travelPackages.id', '=', 'transactionTravelPackageDetails.travelPackageId')
            ->leftJoin('vouchers', 'travelPackages.voucherId', '=', 'vouchers.id')
            ->leftJoin('voucherImages', function ($join) {
                $join->on('voucherImages.voucherId', '=', 'vouchers.id')
                    ->where('voucherImages.isPrimary', 1)
                    ->orderBy('voucherImages.created_at', 'desc');
            })
            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
            ->leftJoin('hotelImages', function ($join) {
                $join->on('hotelImages.hotelId', '=', 'hotels.id')
                    ->where('hotelImages.isPrimary', 1)
                    ->orderBy('hotelImages.created_at', 'desc');
            })
            ->leftJoin('transactionTransportationDetails', 'transactionTransportationDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('transportations', 'transportations.id', '=', 'transactionTransportationDetails.transportationId')
            ->leftJoin('vouchers as transVouchers', 'transportations.voucherId', '=', 'transVouchers.id')
            ->leftJoin('voucherImages as transImages', function ($join) {
                $join->on('transImages.voucherId', '=', 'transVouchers.id')
                    ->where('transImages.isPrimary', 1)
                    ->orderBy('transImages.created_at', 'desc');
            })
            ->where('transactions.transactionStatusId', 3)
            ->select([
                'transactions.id',
                'transactions.transactionNumber',
                'transactions.amountPaid',
                'transactions.currency',
                'transactions.paymentMethod',
                'transactions.paymentReferenceNo',
                'transactions.specialRequest',
                'hotels.hotelName',
                'hotels.city',
                'hotels.country',
                'hotels.latitude',
                'hotels.longitude',
                'hotels.contactNumber',
                'hotels.email as hotelEmail',
                'hotels.checkIn as hotelCheckIn',
                'hotels.checkOut as hotelCheckOut',
                'hotels.address',
                'transactionTypes.transactionType',
                'transactionTravelPackageDetails.desiredDate',
                'transactionTravelPackageDetails.pax',
                'vouchers.city  as tourCity',
                'vouchers.country  as tourCountry',
                'vouchers.voucherName  as tourName',
                'voucherImages.imagePath  as tourImage',
                'roomTypes.bedConfiguration',
                'roomTypes.type',
                'transactionHotelDetails.checkIn',
                'transactionHotelDetails.checkOut',
                'transactionHotelDetails.count',
                'hotelImages.imagePath as image',
                'transactionHotelDetails.hotelId',
                'transVouchers.voucherName as transportationName',
                'transVouchers.city as transportationCity',
                'transVouchers.country as transportationCountry',
                'transImages.imagePath as transportationImage',
                'transactionTransportationDetails.consumedAt as transportationDate',
                'transactionTransportationDetails.count as transportationPax'
            ])
            ->find($transactionId);

        // Load transaction data for event dispatching
        $transactiondata = Transaction::with('user', 'guestInformation', 'transactionDeal.transactionHotelDetail.room.roomType.hotel')
            ->find($transactionId);

        // Check if we have hotel booking data and dispatch event
        if ($transactiondata && $transactiondata->transactionDeal && $transactiondata->transactionDeal->first()) {
            $transactionDeal = $transactiondata->transactionDeal->first();

            if ($transactionDeal->transactionTypeId == 1 && $transactionDeal->transactionHotelDetail && $transactionDeal->transactionHotelDetail->first()) {
                // Get hotel details
                $hotelDetail = $transactionDeal->transactionHotelDetail->first();
                $hotel = $hotelDetail->room->roomType->hotel ?? null;

                if ($hotel) {
                    // Dispatch HotelBooking event instead of sending email directly
                    event(new HotelBooking($transactiondata->user, $transactiondata, $hotel, $transaction));
                }
            }

            // Check for tour booking data and dispatch event
            if ($transactionDeal->transactionTypeId == 2) {
                // Dispatch TourBooking event
                event(new TourBooking($transactiondata->user, $transactiondata, $transaction));
            }
        }

        if (
            $transaction && $transaction->transactionDeal && $transaction->transactionDeal->first() &&
            $transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()
        ) {
            $transactionDetails = Transaction::where('id', $transactionId)->first();
            return view('dining::client.payment-success', compact('transaction', 'transactionDetails'));
        }

        $cancellationPolicy = null;
        if ($transaction && $transaction->hotelId) {
            $cancellationPolicy = CancellationPolicy::where('hotelId', $transaction->hotelId)->first();
        }

        return view('checkout::payment-success', compact('transaction', 'cancellationPolicy'));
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
        return view('checkout::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('checkout::edit');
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
    public function cancelBooking($id)
    {

        $transactionId = $id;

        $transaction = Transaction::query()->find($transactionId);

        if ($transaction->paymentMethod == \App\Enums\TransactionPaymentMethods::MASAYA_POINTS->value && TransactionStatus::cancelled() != $transaction->transactionStatusId) {
            $user = User::query()->findOrFail($transaction->userId);

            MasayaPointService::revertPoints($user, (int)$transaction->amountPaid);
        }

        return $this->cancelHotelBooking($transactionId);

        //        $transaction->update([
        //            'transactionStatusId' => TransactionStatus::cancelled(),
        //        ]);
        //
        //        $transaction = Transaction::query()
        //            ->leftJoin('transactionDeals', 'transactions.id', '=', 'transactionDeals.transactionId')
        //            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
        //            ->leftJoin('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
        //            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
        //            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
        //            ->leftJoin('hotelImages', function ($join) {
        //                $join->on('hotelImages.hotelId', '=', 'hotels.id')
        //                    ->where('hotelImages.isPrimary', 1)
        //                    ->orderBy('hotelImages.created_at', 'desc');
        //            })
        //            ->select([
        //                'transactions.id',
        //                'hotels.hotelName',
        //                'hotels.city',
        //                'hotels.country',
        //                'hotels.latitude',
        //                'hotels.longitude',
        //                'hotels.contactNumber',
        //                'hotels.email',
        //                'roomTypes.bedConfiguration',
        //                'roomTypes.type',
        //                'transactionHotelDetails.checkIn',
        //                'transactionHotelDetails.checkOut',
        //                'hotelImages.imagePath as image',
        //                'transactionHotelDetails.hotelId'
        //            ])
        //            ->find($transactionId);
        //
        //        return view('checkout::cancelled', compact('transaction'));
    }

    public function attachIntentId($tran_id, $intent_id)
    {
        $transaction = Transaction::find($tran_id);
        $transaction->update([
            'intentId' => $intent_id
        ]);
    }

    public function cancelHotelBooking($id)
    {

        DB::beginTransaction();

        // save transaction
        $cancelled = TransactionStatus::cancelled();
        $transaction = Transaction::with('user')->with('guestInformation')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->find($id);

        // update room availability count
        $dates = [];
        foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
            array_push($dates, $transactionHotelDetail['room']['date']);
            $roomType = $transactionHotelDetail['room']['roomType']['type'];
            $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
            $totalAvailability = $room->availability + $transactionHotelDetail['count'];
            // $room->availability -= $transactionHotelDetail['count'];
            // $room->save();

            // update room availability count
            Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                ->update(['availability' => $totalAvailability]);

            $checkIn = $transactionHotelDetail['checkIn'];
            $checkOut = $transactionHotelDetail['checkOut'];
            $count = $transactionHotelDetail['count'];
            $hotelName = $transactionHotelDetail['hotel']['hotelName'];
            $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
            $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
            $location = $transactionHotelDetail['hotel']['address'] . ' ' . $transactionHotelDetail['hotel']['city'] . ', ' . $transactionHotelDetail['hotel']['country'];
            $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
        }

        if (isset($cancellation)) {
            $daysToCancel = $cancellation->daysToCancel;
            $cancellationFee = $cancellation->cancellationFee;
            if ($cancellationFee > 0) {
                $cancellationCost = $transaction->amountPaid * ($cancellationFee / 100);
            } else {
                $cancellationCost = 0;
            }
            $policy = $cancellation->policy;
        } else {
            $daysToCancel = 0;
            $cancellationFee = 0;
            $cancellationCost = 0;
            $policy = 'No Cancellation Policy';
        }
        $cancelUntil = date('F j, Y', strtotime('-' . $daysToCancel . 'days ' . $checkIn));

        $transaction->transactionStatusId = $cancelled;
        $transaction->cancelledDate = date('Y-m-d');
        $transaction->reasonForCancellation = "";
        $transaction->save();

        if (count($dates) > 1) {
            $stayDate = date('F j, Y', strtotime($dates[0])) . ' to ' . date('F j, Y', strtotime($dates[count($dates) - 1]));
        } else {
            $stayDate = date('F j, Y', strtotime($dates[0]));
        }

        // Here goes the refund system
        $validated = ['out_trade_no' => '', 'refund_amount' => '', 'refund_reason' => ''];

        $guestInformation = $transaction['guestInformation'][0];
        $details = [
            'subject' => 'Masaya Trip: Cancelled Booking - ' . $transaction['transactionNumber'],
            'firstName' => $guestInformation['firstName'],
            'lastName' => $guestInformation['lastName'],
            'email' => $guestInformation['email'],
            'mobileNo' => $guestInformation['mobileNo'],
            'roomType' => $roomType,
            'hotelName' => $hotelName,
            'user' => $transaction['user']['firstName'] . ' ' . $transaction['user']['lastName'],
            'dates' => $stayDate,
            'transactionNumber' => $transaction['transactionNumber'],
            'cancelUntil' => $cancelUntil,
            'checkIn' => date('D, F j, Y', strtotime($checkIn)),
            'checkOut' => date('D, F j, Y', strtotime($checkOut)),
            'checkInTime' => date('g:i A', strtotime($hotelCheckIn)),
            'checkOutTime' => date('g:i A', strtotime($hotelCheckOut)),
            'reservation' => count($dates) . ' night(s), ' . $count . ' room(s)',
            'ratePlan' => $room['ratePlan']['inclusion'],
            'location' => $location,
            'amountPaid' => $transaction->currency . ' ' . number_format($transaction->amountPaid),
            'referenceNo' => $transaction->paymentReferenceNo,
            'paymentMethod' => $transaction->paymentMethod,
            'cancellationFee' => $cancellationFee,
            'currency' => $transaction->currency,
            'cancellationCost' => $cancellationCost,
            'policy' => $policy,
            'reasonForCancellation' => $transaction['reasonForCancellation'],
        ];

        $hotelEmail = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['email'];
        $customerEmail = $transaction['user']['email'];
        //            if ($request->input('origin') != null && $request->input('origin') == 'Admin') {
        //                Mail::to($hotelEmail)->send(new AdminCancellation($details));
        //                Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new AdminCustomerCancellation($details));
        //            } else {
        //                Mail::to($hotelEmail)->send(new HotelCancellation($details));
        //                Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new CustomerCancellation($details));
        //            }

        try {
            Mail::to($hotelEmail)->send(new AdminCancellation($details));
            Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new AdminCustomerCancellation($details));
            Mail::to($hotelEmail)->send(new HotelCancellation($details));
            Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new CustomerCancellation($details));
        } catch (\Throwable $th) {
            //throw $th;
        }

        TransactionActionHistory::create([
            'transactionId' => $transaction->id,
            'userId' => Auth::id(),
            'action' => 'Customer Cancelled a Hotel Booking',
            'description' => $transaction->transactionNumber . ' booking has been cancelled by customer.',
        ]);

        DB::commit();

        $transaction = Transaction::query()
            ->leftJoin('transactionDeals', 'transactions.id', '=', 'transactionDeals.transactionId')
            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
            ->leftJoin('hotelImages', function ($join) {
                $join->on('hotelImages.hotelId', '=', 'hotels.id')
                    ->where('hotelImages.isPrimary', 1)
                    ->orderBy('hotelImages.created_at', 'desc');
            })
            ->select([
                'transactions.id',
                'hotels.hotelName',
                'hotels.city',
                'hotels.country',
                'hotels.latitude',
                'hotels.longitude',
                'hotels.contactNumber',
                'hotels.email',
                'roomTypes.bedConfiguration',
                'roomTypes.type',
                'transactionHotelDetails.checkIn',
                'transactionHotelDetails.checkOut',
                'hotelImages.imagePath as image',
                'transactionHotelDetails.hotelId'
            ])
            ->find($transaction->id);

        return view('checkout::cancelled', compact('transaction'));
    }
}
