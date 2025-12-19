<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use App\Models\Transportation;
use App\Models\Voucher;
use App\Models\Transaction;
use App\Models\TransactionDeal;
use App\Models\TransactionStatus;
use App\Models\TransactionTransportationDetail;
use App\Models\GuestInformation;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Str;

class TransportationController extends Controller
{
    public function index(Request $request)
    {
        $query = Transportation::whereHas('voucher', function ($q) {
            $q->where('status', 1);
        })->with(['voucher.voucherImage', 'voucher.reviews', 'schedules', 'transportationCategory']);

        if ($request->has('location') && $request->location != '') {
            $query->where(function ($q) use ($request) {
                $q->where('startingPoint', 'like', '%' . $request->location . '%')
                    ->orWhere('endPoint', 'like', '%' . $request->location . '%');
            });
        }

        // Apply sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->join('vouchers', 'transportations.voucherId', '=', 'vouchers.id')
                        ->orderBy('vouchers.price', 'asc')
                        ->select('transportations.*');
                    break;
                case 'price_high':
                    $query->join('vouchers', 'transportations.voucherId', '=', 'vouchers.id')
                        ->orderBy('vouchers.price', 'desc')
                        ->select('transportations.*');
                    break;
            }
        }

        // Apply car type filter
        if ($request->has('car_type') && is_array($request->car_type)) {
            $query->whereHas('carRental', function ($q) use ($request) {
                $q->whereIn('carType', $request->car_type);
            });
        }

        $transportations = $query->paginate(12);

        if ($request->ajax()) {
            return view('customer.transportation.partials.list_items', compact('transportations'))->render();
        }

        return view('customer.transportation.listTransportation', compact('transportations'));
    }

    public function show($id)
    {
        $transportation = Transportation::with(['voucher.voucherImage', 'schedules', 'transportationCategory'])
            ->where('id', $id)
            ->firstOrFail();

        return view('customer.transportation.detail', compact('transportation'));
    }

    public function book(Request $request, $id)
    {
        $transportation = Transportation::with(['voucher', 'schedules', 'transportationCategory'])
            ->where('id', $id)
            ->firstOrFail();

        $date = $request->input('date');
        $timeSlot = $request->input('time_slot');
        $passengers = $request->input('passengers', 1);

        // Validation
        if (!$date) {
            return back()->withErrors(['msg' => 'Please select a date for your trip.'])->withInput();
        }

        // Validate time slot if multiple schedules exist
        if ($transportation->schedules->count() > 1 && !$timeSlot) {
            return back()->withErrors(['msg' => 'Please select a time slot for your trip.'])->withInput();
        }

        // If single schedule and no time passed
        if ($transportation->schedules->count() == 1 && !$timeSlot) {
            $timeSlot = $transportation->schedules->first()->start_time;
        }

        // Availability Check
        $checkDate = date('Y-m-d', strtotime($date));

        $bookedCount = TransactionTransportationDetail::where('transportationId', $transportation->id)
            ->where('consumedAt', 'like', $checkDate . '%')
            ->sum('count');

        $totalCapacity = $transportation->voucher->quantity;

        if (($bookedCount + $passengers) > $totalCapacity) {
            return back()->withErrors(['msg' => 'Not enough seats available. Available: ' . ($totalCapacity - $bookedCount)])->withInput();
        }

        // Create Pending Transaction
        try {
            DB::beginTransaction();

            $user = Auth::user();

            // 1. Transaction
            $transactionNo = $this->generateTransactionNumber();
            $unpaidStatusId = TransactionStatus::unpaid() ?? 1;

            $totalPrice = $transportation->voucher->price * $passengers;

            // Handle currency conversion if needed (similar to Tours but keeping simple for now or copying Tours logic)
            $currency = session('currency', 'PHP');
            // For now assume price is in PHP base. If convert, need service.

            $transaction = new Transaction([
                'transactionNumber' => $transactionNo,
                'userId' => $user ? $user->id : null,
                'transactionStatusId' => $unpaidStatusId,
                'orderDate' => now(),
                'paymentMethod' => 'N/A',
                'unitPrice' => $transportation->voucher->price,
                'totalPrice' => $totalPrice,
                'currency' => $currency,
            ]);
            $transaction->save();

            // 2. Transaction Deal & Type
            $transactionType = TransactionType::firstOrCreate(
                ['transactionType' => 'Transportation']
            );

            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionType->id,
            ]);
            $transactionDeal->save();

            // 3. Transportation Detail
            do {
                $voucherNo = Str::upper(Str::random(18));
            } while (TransactionTransportationDetail::where('voucherNo', $voucherNo)->exists());

            $detail = new TransactionTransportationDetail([
                'transactionDealsId' => $transactionDeal->id,
                'transportationId' => $transportation->id,
                'voucherNo' => $voucherNo,
                'count' => $passengers,
                'consumedAt' => $date . ($timeSlot ? ' ' . $timeSlot : ''),
            ]);
            $detail->save();

            DB::commit();

            // Redirect to Checkout Page
            return redirect()->route('customer.transportation.checkout', Crypt::encryptString($transaction->id));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => 'Error isolating booking: ' . $e->getMessage()]);
        }
    }

    public function checkout($id)
    {
        // dd($id);
        try {
            if (Auth::check() && ! Auth::user()->isCustomer()) {
                return redirect('/adminLogin')->with(['error' => 'This is an admin account. Please use a different browser or log out your administrator account to browse Masaya Trip.']);
            }

            $decryptedId = Crypt::decryptString($id);
            $data = Transaction::with([
                'transactionDeal.transactionTransportationDetails.transportation.voucher.voucherImage',
                'transactionDeal.transactionTransportationDetails.transportation.merchant.merchantPolicy',
                'transactionDeal.transactionTransportationDetails.transportation.merchant.merchantTermsAndConditions',
                'guestInformation',
                'user',
            ])->find($decryptedId);

            if (!$data) {
                Log::error('Error loading: ' . $decryptedId);
                return redirect('/transportations');
            }

            if ($data->transactionDeal->isEmpty() || $data->transactionDeal[0]->transactionTransportationDetails->isEmpty()) {
                Log::error('Transaction data incomplete for ID: ' . $decryptedId);
                return redirect('/transportations')->withErrors(['msg' => 'Transaction data incomplete.']);
            }

            // Prepare data for Vue similar to Tours
            $transportation_detail = $data->transactionDeal[0]->transactionTransportationDetails[0];
            $currency = $data->currency;

            // Calculate Masaya Points for view
            $unitPoints = $transportation_detail->transportation->voucher->masayaPoints;
            $masayaPoints = $unitPoints * $transportation_detail->count;

            $transaction = \App\Http\Resources\Transportation\TransactionResource::make($data)->toJson();
            $paymentMethods = \Modules\PaymentGateway\Models\PaymentMethod::where('active_status', 1)->pluck('method');
            return view('customer.transportation.checkout', [
                'transaction'        => $transaction,
                'id'                 => $id,
                'payment_methods'    => $paymentMethods,
                'masayaPoints'       => $masayaPoints,
                'membershipDiscount' => 0, // Implement if needed
            ]);
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error loading checkout: ' . $e->getMessage());
            return redirect('/transportations')->withErrors(['msg' => 'Error loading checkout: ' . $e->getMessage()]);
        }
    }

    public function confirmBooking(Request $request, $id)
    {
        try {
            $decryptedId = Crypt::decryptString($id);
            $transaction = Transaction::with(['transactionDeal.transactionTransportationDetails'])->findOrFail($decryptedId);

            // Save guest information
            $guestInfo = GuestInformation::updateOrCreate(
                ['transactionId' => $transaction->id],
                [
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNo' => $request->input('phone'),
                    'countryCode' => $request->input('countryCodeCheckout'),
                    'specialRequest' => $request->input('specialRequest'),
                    'desiredDate' => $request->input('desiredDate') != null ? date('Y-m-d', strtotime($request->input('desiredDate'))) : null,
                ]
            );

            // Redirect to payment page
            return redirect()->route('customer.transportation.payment', ['id' => $id]);
        } catch (\Exception $e) {
            Log::error('Error confirming transportation booking: ' . $e->getMessage());
            return redirect()->back()->withInput()->with([
                'response' => [
                    'message' => 'Validation Error',
                    'errors' => [['An error occurred while processing your booking. Please try again.']]
                ],
            ]);
        }
    }



    public function payment($id)
    {
        try {
            $decryptedId = Crypt::decryptString($id);
            $transaction = Transaction::with(['transactionDeal.transactionTransportationDetails.transportation.voucher.images', 'transactionDeal.transactionTransportationDetails.transportation.transportationCategory'])->findOrFail($decryptedId);

            $detail = TransactionTransportationDetail::where('transactionDealsId', $transaction->transactionDeal->first()->id)->first();

            $transportation = $detail->transportation;
            $date = $detail->consumedAt;

            $dateTime = new \DateTime($date);
            $dateOnly = $dateTime->format('Y-m-d');
            $timeSlot = $dateTime->format('H:i:s');

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', config('app.url') . '/api/customer/profile/' . Auth::id(), [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $profile = json_decode($response->getBody()->getContents(), true);

            return view('customer.transportation.payment', [
                'transaction' => $transaction,
                'transportation' => $transportation,
                'date' => $dateOnly,
                'timeSlot' => $timeSlot != '00:00:00' ? $timeSlot : null,
                'masaya' => app(\App\Services\MasayaServices::class),
                'masayaPoints' => 0, // This variable seems unused in blade if we use memberDetails, but keeping it
                'memberDetails' => $profile['profile'], // matching TourController
                'profile' => $profile['profile'], // keeping for compatibility if needed
                'checkAvailability' => ['message' => 'Success'],
                'noOfRooms' => 1,
                'nights' => 1,
            ]);
        } catch (DecryptException $e) {
            abort(404);
        }
    }

    public function confirmBankPayment(Request $request, $id)
    {
        try {
            $transactionId = Crypt::decryptString($id);
            $transaction = Transaction::findOrFail($transactionId);

            // 1. Prepare PayMaya Payload
            $client = new \GuzzleHttp\Client();

            // Mock items
            $items = [
                [
                    'name' => 'Transportation Booking',
                    'quantity' => 1,
                    'code' => 'TRANS-' . $transaction->id,
                    'amount' => [
                        'value' => $transaction->totalPrice,
                        'details' => [
                            'discount' => 0,
                            'serviceCharge' => 0,
                            'shippingFee' => 0,
                            'tax' => 0,
                            'subtotal' => $transaction->totalPrice
                        ]
                    ],
                    'totalAmount' => [
                        'value' => $transaction->totalPrice,
                        'details' => [
                            'discount' => 0,
                            'serviceCharge' => 0,
                            'shippingFee' => 0,
                            'tax' => 0,
                            'subtotal' => $transaction->totalPrice
                        ]
                    ]
                ]
            ];

            $user = Auth::user();

            $response = $client->request('POST', 'https://pg-sandbox.paymaya.com/checkout/v1/checkouts', [
                'headers' => [
                    'accept' => 'application/json',
                    'authorization' => 'Basic ' . base64_encode(env('MAYA_PK')),
                    'content-type' => 'application/json',
                ],
                'body' => json_encode([
                    "totalAmount" => [
                        "value" => $transaction->totalPrice,
                        "currency" => "PHP"
                    ],
                    "buyer" => [
                        "contact" => ["phone" => $user ? $user->mobileNo : '0000000000', "email" => $user ? $user->email : 'email@example.com'],
                        "firstName" => $user ? $user->firstName : 'Guest',
                        "lastName" => $user ? $user->lastName : 'User'
                    ],
                    "redirectUrl" => [
                        "success" => route('customer.transportation.paymentSuccess', ['id' => $id]),
                        "failure" => route('customer.transportation.paymentFailed', ['id' => $id]),
                        "cancel" => route('customer.transportation.paymentFailed', ['id' => $id]),
                    ],
                    "requestReferenceNumber" => $transaction->transactionNumber,
                    "items" => $items
                ]),
            ]);

            $responseBody = json_decode($response->getBody()->getContents(), true);

            // Redirect to PayMaya Checkout
            if (isset($responseBody['redirectUrl'])) {
                return redirect($responseBody['redirectUrl']);
            }

            return back()->with('response', ['message' => 'Error', 'errors' => [['Failed to initiate payment.']]]);
        } catch (\Exception $e) {
            return back()->with('response', ['message' => 'Error', 'errors' => [[$e->getMessage()]]]);
        }
    }

    public function paymentSuccess($id)
    {
        $transactionId = Crypt::decryptString($id);
        $transaction = Transaction::with(['transactionDeal.transactionTransportationDetails.transportation.voucher', 'transactionDeal.transactionTransportationDetails.transportation.transportationCategory'])->find($transactionId);
        if ($transaction) {
            $paidStatus = TransactionStatus::where('transactionStatus', 'Paid')->first();
            $transaction->transactionStatusId = $paidStatus->id;
            $transaction->paymentMethod = 'Credit Card';
            $transaction->save();
        }
        return view('customer.transportation.success', compact('transaction'));
    }

    public function paymentFailed($id)
    {
        return redirect()->route('customer.transportation.payment', ['id' => $id])->with('response', ['message' => 'Validation Error', 'errors' => [['Payment Failed or Cancelled.']]]);
    }

    public function getTransactionItems($transactionId, $amountPaid, $paymentReferenceNo)
    {
        try {
            $transactionId = Crypt::decryptString($transactionId);
            $transaction = Transaction::with(['transactionDeal.transactionTransportationDetails.transportation.voucher', 'transactionDeal.transactionTransportationDetails.transportation.transportationCategory'])->findOrFail($transactionId);

            $items = [];
            $item = $transaction->transactionDeal[0]->transactionTransportationDetails[0];

            $rooms = [
                'amount' => ['value' => $item->transportation->voucher->price, 'description' => 'per person'],
                'totalAmount' => ['value' => $amountPaid],
                'name' => $item->transportation->voucher->voucherName,
                'code' => 'TRANS-' . $item->transportation->id,
                'description' => 'Transportation Booking',
                'quantity' => $item->count,
            ];

            array_push($items, $rooms);

            $transactionDetails = [
                'successRedirectUrl' => env('APP_URL') . '/voucherPayment/transportation/paymaya/success/' . $paymentReferenceNo . '/' . Crypt::encryptString($transactionId),
                'failureRedirectUrl' => env('APP_URL') . '/transportation/payment/' . Crypt::encryptString($transactionId),
                'items' => $items,
                'transaction' => $transaction,
                'amountPaid' => $amountPaid,
                'paymentReferenceNo' => $paymentReferenceNo,
            ];

            return $transactionDetails;
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function processPaymentSuccess($request)
    {
        try {
            $id = Crypt::decryptString($request['transactionId']);
            $transaction = Transaction::findOrFail($id);

            $paidStatus = TransactionStatus::where('transactionStatus', 'Paid')->first();
            $transaction->transactionStatusId = $paidStatus->id;
            $transaction->paymentMethod = $request['paymentMethod'];
            $transaction->paymentReferenceNo = $request['paymentReferenceNo'];
            $transaction->save();

            // Should redirect to success page
            return redirect()->route('customer.transportation.paymentSuccess', ['id' => Crypt::encryptString($id)]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    private function generateTransactionNumber()
    {
        $currentYear = date('Y');
        $count = Transaction::whereYear('created_at', $currentYear)->count();
        return 'MTI-' . $currentYear . '-' . sprintf('%04d', $count + 1);
    }
}
