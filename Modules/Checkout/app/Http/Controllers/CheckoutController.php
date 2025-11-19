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
use App\Services\BookingService;
use App\Services\MasayaPointService;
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
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\Preference\Models\Currency;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('checkout::index');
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
                    $currency = session()->get('currency') ?? 'PHP';

                    $currencyData = Currency::where('currency', $currency)->first();
                    if($currencyData){

                        if($currencyData->currency_ratio > 0){
                            $pointsCredited = (int)($transaction->amount / $currencyData->currency_ratio);
                            MasayaPointService::setPoints($user, $pointsCredited);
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

    public function createIntent(Request $request,AirwallexService $airwallexService)
    {
        return $airwallexService->createPaymentIntent(
            $request['amount'],
            $request['currency'],
            $request['merchantOrderId'],
            $request['orderId'],
            $request['returnUrl'],
        );
    }

    public function payWithMasaya($id, Request $request)
    {
        try {
            if( MasayaPointService::deductPoints(auth()->user(),(int)$request['amount'])){

                $transaction = Transaction::with(['userVouchers', 'userVouchers.voucherRestaurant'])->where('id', $id)->first();

                $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
                $transaction->transactionStatusId = $status->id;
                $transaction->transactionNumber = $this->generateTransactionNo();
                $transaction->paymentMethod = \App\Enums\TransactionPaymentMethods::MASAYA_POINTS->value;
                $transaction->amountPaid = $request['amount'];
                $transaction->save();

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
                            'currency_code'           => 'PHP',
                            'currency'           => 'PHP',
                            'payment_method'      => 'Masaya Points',                        // or keep payment_method and adjust map
                            'paymentMethod'     => 'Masaya Points',
                            'qr_code'            => $qrCodeUrl,
                            'special_requests'   => $transaction->specialRequest ?? '',
                            'voucher_id'         => $userVoucher->unique_identifier,
                            'reservation_date'   => $userVoucher->reservation_date ?? date('F j, Y'), // was reservationDate
                            'reservation_time'   => $userVoucher->reservation_time ?? date('g:i A'),  // was reservationTime
                        ];

                        
                        Mail::to(auth()->user()->email)->send(
                            new DynamicEmail('dining-confirmation', $emailData, $transaction->user)
                        );
                    }

                } catch (\Exception $th) {
                    \Log::error("Error in payWithMasaya: " . $th->getMessage());
                }

                $paidTransactions = Transaction::where('userId', auth()->user()->id)
                    ->where('transactionStatusId', $status->id)
                    ->count();

                if($paidTransactions === 1){
                    $settings = MasayaPointsSetting::find(1);

                    if ($settings) {
                        MasayaPointService::setPoints(auth()->user(),$settings->first_purchase_reward);
                    }
                }

                if($deals && $deals->transactionTypeId === 2){
                    return response()->json(['message' => 'Success'], 200);
                }else{
                    return $this->success($id);
                }


            }else{
                return response()->json([
                    'message' => 'Insufficient Masaya Points'
                ], 402);
            }
        }catch (\Exception $exception){
            return response()->json([
                'message' => 'An error occurred',
                'error' => $exception->getMessage()
            ], 500);
        }
    }
    public function updateIntent(Request $request,$id,AirwallexService $airwallexService)
    {
        return $airwallexService->updatePaymentIntent(
            $id,
            $request['amount'],
            $request['metadata'],
            $request['returnUrl'],
        );
    }
     public function getIntent($id,AirwallexService $airwallexService)
    {
        return $airwallexService->retrievePaymentIntent($id);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function paymentSuccess($id,AirwallexService $airwallexService)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionType')->find($id);

            if($transaction->transactionStatusId !== 4) {
                $intent = $airwallexService->retrievePaymentIntent($transaction->intentId);

                $status = TransactionStatus::where('transactionStatus', \App\Enums\TransactionStatus::PAID)->select(['id'])->first();
                $transaction->transactionStatusId = $status->id;
                $transaction->transactionNumber = $this->generateTransactionNo();
                $transaction->paymentMethod = $intent['latest_payment_attempt']['payment_method']['type'];
                $transaction->currency = $intent['currency'];
                $transaction->amountPaid = $intent['amount'];
                $transaction->save();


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
                            'reservation_date'   => $userVoucher->reservation_date ?? date('F j, Y'), // was reservationDate
                            'reservation_time'   => $userVoucher->reservation_time ?? date('g:i A'),  // was reservationTime
                        ];
                        
                        Mail::to(auth()->user()->email)->send(
                            new DynamicEmail('dining-confirmation', $emailData, $transaction->user)
                        );
                    }
                }catch (\Exception $th) {
                    //throw $th;
                }
            }else{
                return redirect('/');
            }

            return $this->success($transaction->id);
        }catch (\Exception $exception){
            throw $exception;
        }


    }
    public function generateTransactionNo()
    {
        try {
            $paid = TransactionStatus::paid();
            $currentYear = date('Y');
            $count = Transaction::where('transactionNumber', '!=', null)->count();
            $transactionNo = 'MASAYA-'.$currentYear.'-'.sprintf('%04d', $count + 1);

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
                'transactionHotelDetails.hotelId'
            ])
            ->find($transactionId);

        // // Load additional data
        // $transactiondata = Transaction::with([
        //     'user',
        //     'guestInformation',
        //     'transactionDeal.transactionHotelDetail.room.roomType.hotel',
        //     'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage'
        // ])->find($transactionId);


    //     // Helper: mark email sent in DB if column exists, otherwise use cache fallback
    // $markSent = function ($txId, $typeKey) {
    //     $dbCol = $typeKey . '_email_sent'; // e.g. hotel_email_sent, tour_email_sent
    //     if (Schema::hasColumn('transactions', $dbCol)) {
    //         // update column on transaction (silently ignore if update fails)
    //         try {
    //             Transaction::where('id', $txId)->update([$dbCol => 1]);
    //         } catch (\Throwable $e) {
    //             Log::warning("Could not update {$dbCol} on transaction {$txId}: " . $e->getMessage());
    //         }
    //     } else {
    //         // Cache key fallback - expire after many days
    //         $cacheKey = "transaction_email_sent_{$txId}_{$typeKey}";
    //         Cache::put($cacheKey, true, Carbon::now()->addDays(3650));
    //     }
    // };

    // $hasSent = function ($txId, $typeKey) {
    //     $dbCol = $typeKey . '_email_sent';
    //     if (Schema::hasColumn('transactions', $dbCol)) {
    //         $tx = Transaction::select($dbCol)->find($txId);
    //         return $tx && $tx->{$dbCol};
    //     } else {
    //         $cacheKey = "transaction_email_sent_{$txId}_{$typeKey}";
    //         return Cache::has($cacheKey);
    //     }
    // };


    //     try {
    //         if ($transactiondata
    //             && $transactiondata->transactionDeal
    //             && $transactiondata->transactionDeal->first()
    //             && $transactiondata->transactionDeal->first()->transactionTypeId == 1
    //         ) {
    //             $txDeal = $transactiondata->transactionDeal->first();

    //             if ($txDeal->transactionHotelDetail && $txDeal->transactionHotelDetail->first()) {
    //                 // check idempotency
    //                 if (! $hasSent($transactiondata->id, 'hotel')) {
    //                     $hotelDetail = $txDeal->transactionHotelDetail->first();
    //                     $roomType = $hotelDetail->room->roomType ?? null;
    //                     $hotel = $roomType ? $roomType->hotel : null;

    //                     if ($hotel && $roomType) {
    //                         $guest = $transactiondata->guestInformation->first();
    //                         $firstName = $guest ? $guest->firstName : $transactiondata->user->firstName;
    //                         $lastName  = $guest ? $guest->lastName  : $transactiondata->user->lastName;
    //                         $email     = $guest ? $guest->email     : $transactiondata->user->email;
    //                         $phone     = $guest ? $guest->mobileNo  : $transactiondata->user->mobileNumber;

    //                         $hotelAddress = trim($hotel->address . ' ' . $hotel->city . ', ' . $hotel->country);
    //                         $cancelUntil = date('F j, Y', strtotime($hotelDetail->checkIn));

    //                         $hotelEmailData = [
    //                             'first_name'         => $firstName,
    //                             'last_name'          => $lastName,
    //                             'customer_name'      => $firstName . ' ' . $lastName,
    //                             'customer_email'     => $email,
    //                             'customer_phone'     => $phone,
    //                             'hotel_name'         => $hotel->hotelName,
    //                             'hotel_address'      => $hotelAddress,
    //                             'hotel_phone'        => $hotel->contactNumber,
    //                             'hotel_email'        => $hotel->email,
    //                             'room_type'          => $roomType->type,
    //                             'inclusions'         => '',
    //                             'booking_number'     => $transactiondata->transactionNumber,
    //                             'transaction_id'     => $transactiondata->transactionNumber,
    //                             'transaction_number' => $transactiondata->transactionNumber,
    //                             'check_in_date'      => date('D, F j, Y', strtotime($hotelDetail->checkIn)),
    //                             'check_out_date'     => date('D, F j, Y', strtotime($hotelDetail->checkOut)),
    //                             'check_in_time'      => date('g:i A', strtotime($hotel->hotelCheckIn)),
    //                             'check_out_time'     => date('g:i A', strtotime($hotel->hotelCheckOut)),
    //                             'reservation_summary'=> ($hotelDetail->count ?? 0) . ' room(s)',
    //                             'currency'           => $transactiondata->currency,
    //                             'amount_paid'        => number_format($transactiondata->amountPaid, 2),
    //                             'payment_method'     => $transactiondata->paymentMethod,
    //                             'payment_reference_no'=> $transactiondata->paymentReferenceNo ?? '',
    //                             'cancellation_fee'   => 0,
    //                             'cancellation_cost'  => 0,
    //                             'cancellation_policy'=> 'No Cancellation Policy',
    //                             'cancel_until'       => $cancelUntil,
    //                             'cancellation_link'  => env('APP_URL') . '/bookingDetail/' . Crypt::encryptString($transactiondata->id),
    //                             'special_request'    => $transactiondata->specialRequest,
    //                         ];

    //                         try {
    //                             Mail::to($email)->send(new DynamicEmail('hotel-confirmation', $hotelEmailData, $transactiondata->user));
    //                             // mark as sent
    //                             $markSent($transactiondata->id, 'hotel');
    //                         } catch (\Throwable $e) {
    //                             Log::error('Error sending hotel confirmation email for transaction ' . $transactiondata->id . ': ' . $e->getMessage());
    //                         }
    //                     }
    //                 } // end idempotency check
    //             }
    //         }
    //     } catch (\Throwable $e) {
    //         Log::error('Hotel email section error for transaction ' . $transactionId . ': ' . $e->getMessage());
    //     }

        // ------------------------
        // TOUR/TRAVEL EMAIL (if travel transaction)
        // ------------------------
        // try {
        //     if ($transactiondata
        //         && $transactiondata->transactionDeal
        //         && $transactiondata->transactionDeal->first()
        //         && $transactiondata->transactionDeal->first()->transactionTypeId == 2
        //     ) {
        //         $deal = $transactiondata->transactionDeal->first();
        //         $travelDetail = $deal->transactionTravelPackageDetail ?? null;
        //         $tour = $travelDetail && $travelDetail->travelPackage ? $travelDetail->travelPackage : null;

        //         if ($tour) {
        //             if (! $hasSent($transactiondata->id, 'tour')) {
        //                 // Get primary image if present
        //                 $tourImage = null;
        //                 if ($tour->voucher && $tour->voucher->voucherImage) {
        //                     $tourImage = $tour->voucher->voucherImage->where('isPrimary', 1)->sortByDesc('created_at')->first();
        //                 }

        //                 $tourEmailData = [
        //                     'first_name'         => $transactiondata->user->firstName,
        //                     'last_name'          => $transactiondata->user->lastName,
        //                     'customer_name'      => $transactiondata->user->firstName . ' ' . $transactiondata->user->lastName,
        //                     'customer_email'     => $transactiondata->user->email,
        //                     'customer_phone'     => $transactiondata->user->mobileNumber,
        //                     'tour_name'          => $tour->voucher->voucherName ?? ($tour->name ?? null),
        //                     'tour_city'          => $tour->voucher->city ?? null,
        //                     'tour_country'       => $tour->voucher->country ?? null,
        //                     'tour_date'          => $travelDetail ? date('D, F j, Y', strtotime($travelDetail->desiredDate)) : null,
        //                     'tour_pax'           => $travelDetail->pax ?? null,
        //                     'tour_image'         => $tourImage ? $tourImage->imagePath : null,
        //                     'booking_number'     => $transactiondata->transactionNumber,
        //                     'transaction_number' => $transactiondata->transactionNumber,
        //                     'transaction_id'     => $transactiondata->transactionNumber,
        //                     'currency'           => $transactiondata->currency,
        //                     'amount_paid'        => number_format($transactiondata->amountPaid, 2),
        //                     'payment_method'     => $transactiondata->paymentMethod,
        //                     'payment_reference_no'=> $transactiondata->paymentReferenceNo ?? '',
        //                     'special_request'    => $transactiondata->specialRequest,
        //                     'tour_location'      => ($tour->voucher->city ?? '') . ', ' . ($tour->voucher->country ?? ''),
        //                 ];

        //                 try {
        //                     Mail::to($transactiondata->user->email)->send(new DynamicEmail('tour-confirmation', $tourEmailData, $transactiondata->user));
        //                     // mark as sent
        //                     $markSent($transactiondata->id, 'tour');
        //                 } catch (\Throwable $e) {
        //                     Log::error('Error sending tour confirmation email for transaction ' . $transactiondata->id . ': ' . $e->getMessage());
        //                 }
        //             }
        //         }
        //     }
        // } catch (\Throwable $e) {
        //     Log::error('Tour email section error for transaction ' . $transactionId . ': ' . $e->getMessage());
        // }
                $transactiondata = Transaction::with('user', 'guestInformation', 'transactionDeal.transactionHotelDetail.room.roomType.hotel')
            ->find($transactionId);


        // Check if we have hotel booking data
        if ($transactiondata && $transactiondata->transactionDeal && $transactiondata->transactionDeal->first()) {
            $transactionDeal = $transactiondata->transactionDeal->first();
            
            if ($transactionDeal->transactionHotelDetail && $transactionDeal->transactionHotelDetail->first()) {
                // Get hotel details
                $hotelDetail = $transactionDeal->transactionHotelDetail->first();
                $hotel = $hotelDetail->room->roomType->hotel ?? null;
                $roomType = $hotelDetail->room->roomType ?? null;
                
                if ($hotel && $roomType) {
                    // Get guest information
                    $guestInformation = $transactiondata->guestInformation->first();
                    
                    // Prepare dates
                    $dates = [];
                    $dates[] = $hotelDetail->checkIn;
                    $stayDate = date('F j, Y', strtotime($hotelDetail->checkIn)) . ' to ' .
                                date('F j, Y', strtotime($hotelDetail->checkOut));

                    $count = $hotelDetail->count;

                    $location = $hotel->address . ' ' . $hotel->city . ', ' . $hotel->country;

                    // Cancellation info (using default values for now)
                    $cancellationFee = 0;
                    $cancellationCost = 0;
                    $policy = 'No Cancellation Policy';
                    $cancelUntil = date('F j, Y', strtotime($hotelDetail->checkIn));

                    // Prepare email data with correct mappings for hotel template
                    $emailData = [
                        // Guest / customer
                        'first_name' => $guestInformation ? $guestInformation->firstName : $transactiondata->user->firstName,
                        'last_name' => $guestInformation ? $guestInformation->lastName : $transactiondata->user->lastName,
                        'customer_name' => $guestInformation ? ($guestInformation->firstName . ' ' . $guestInformation->lastName) : 
                                          ($transactiondata->user->firstName . ' ' . $transactiondata->user->lastName),
                        'customer_email' => $guestInformation ? $guestInformation->email : $transactiondata->user->email,
                        'customer_phone' => $guestInformation ? $guestInformation->mobileNo : $transactiondata->user->mobileNumber,

                        // Hotel & room
                        'hotel_name' => trim($hotel->hotelName),
                        'hotel_address' => $location,
                        'hotel_phone' => $hotel->contactNumber,
                        'hotel_email' => $hotel->email,
                        'room_type' => $roomType->type,
                        'inclusions' => '',

                        // Booking / stay info
                        'booking_number' => $transactiondata->transactionNumber,
                        'transaction_id' => $transactiondata->transactionNumber,
                        'transaction_number' => $transactiondata->transactionNumber,
                        'check_in_date' => date('D, F j, Y', strtotime($hotelDetail->checkIn)),
                        'check_out_date' => date('D, F j, Y', strtotime($hotelDetail->checkOut)),
                        'check_in_time' => date('g:i A', strtotime($hotel->hotelCheckIn)),
                        'check_out_time' => date('g:i A', strtotime($hotel->hotelCheckOut)),
                        'reservation_summary' => count($dates) . ' night(s), ' . $count . ' room(s)',

                        // Payment
                        'currency' => $transactiondata->currency,
                        'amount_paid' => number_format($transactiondata->amountPaid, 2),
                        'payment_method' => $transactiondata->paymentMethod,
                        'payment_reference_no' => $transactiondata->paymentReferenceNo ?? '',

                        // Cancellation
                        'cancellation_fee' => $cancellationFee,
                        'cancellation_cost' => $cancellationCost,
                        'cancellation_policy' => $policy,
                        'cancel_until' => $cancelUntil,
                        'cancellation_link' => env('APP_URL') . '/bookingDetail/' . Crypt::encryptString($transactiondata->id),

                        // Other
                        'special_request' => $transactiondata->specialRequest,
                    ];

                    // Send hotel confirmation email
                    try {
                        Mail::to($transactiondata->user->email)->send(
                            new DynamicEmail('hotel-confirmation', $emailData, $transactiondata->user)
                        );
                    } catch (\Exception $e) {
                        \Log::error('Error sending hotel confirmation email: ' . $e->getMessage());
                    }
                }
            }
        }

        if ($transaction && $transaction->transactionDeal && $transaction->transactionDeal->first() && 
            $transaction->transactionDeal->first()->transactionTypeId == TransactionType::diningTransactionType()) {
            $transactionDetails = Transaction::where('id', $transactionId)->first();
            return view('dining::client.payment-success', compact('transaction', 'transactionDetails'));
        }

        return view('checkout::payment-success', compact('transaction'));
    }

    /**fix 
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

            MasayaPointService::revertPoints($user,(int)$transaction->amountPaid);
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

    public function attachIntentId($tran_id,$intent_id)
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
                $location = $transactionHotelDetail['hotel']['address'].' '.$transactionHotelDetail['hotel']['city'].', '.$transactionHotelDetail['hotel']['country'];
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
            $cancelUntil = date('F j, Y', strtotime('-'.$daysToCancel.'days '.$checkIn));

            $transaction->transactionStatusId = $cancelled;
            $transaction->cancelledDate = date('Y-m-d');
            $transaction->reasonForCancellation = "";
            $transaction->save();

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])).' to '.date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            // Here goes the refund system
            $validated = ['out_trade_no' => '', 'refund_amount' => '', 'refund_reason' => ''];

            $guestInformation = $transaction['guestInformation'][0];
            $details = [
                'subject' => '[TEST BOOKING ONLY] Masaya Trip: Cancelled Booking - '.$transaction['transactionNumber'],
                'firstName' => $guestInformation['firstName'],
                'lastName' => $guestInformation['lastName'],
                'email' => $guestInformation['email'],
                'mobileNo' => $guestInformation['mobileNo'],
                'roomType' => $roomType,
                'hotelName' => $hotelName,
                'user' => $transaction['user']['firstName'].' '.$transaction['user']['lastName'],
                'dates' => $stayDate,
                'transactionNumber' => $transaction['transactionNumber'],
                'cancelUntil' => $cancelUntil,
                'checkIn' => date('D, F j, Y', strtotime($checkIn)),
                'checkOut' => date('D, F j, Y', strtotime($checkOut)),
                'checkInTime' => date('g:i A', strtotime($hotelCheckIn)),
                'checkOutTime' => date('g:i A', strtotime($hotelCheckOut)),
                'reservation' => count($dates).' night(s), '.$count.' room(s)',
                'ratePlan' => $room['ratePlan']['inclusion'],
                'location' => $location,
                'amountPaid' => $transaction->currency.' '.number_format($transaction->amountPaid),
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
                'description' => $transaction->transactionNumber.' booking has been cancelled by customer.',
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
