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
use Illuminate\Contracts\Encryption\DecryptException;

class TransportationController extends Controller
{
    public function index(Request $request)
    {
        $query = Transportation::whereHas('voucher', function ($q) {
            $q->where('status', 'active')
              ->where('is_deleted', 0);
        })->with(['voucher.images', 'schedules', 'transportationCategory']);

        if ($request->has('location') && $request->location != '') {
             $query->where(function($q) use ($request) {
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

        $transportations = $query->paginate(12);

        return view('customer.transportation.listTransportation', compact('transportations'));
    }

    public function show($id)
    {
        $transportation = Transportation::with(['voucher.images', 'schedules', 'transportationCategory'])
            ->where('id', $id)
            ->firstOrFail();

        return view('customer.transportation.detail', compact('transportation'));
    }

    public function checkout(Request $request, $id)
    {
        $transportation = Transportation::with(['voucher', 'schedules', 'transportationCategory'])
            ->where('id', $id)
            ->firstOrFail();

        $date = $request->input('date');
        $timeSlot = $request->input('time_slot');

        return view('customer.transportation.checkout', compact('transportation', 'date', 'timeSlot'));
    }

    public function processCheckout(Request $request)
    {
        $validated = $request->validate([
            'transportation_id' => 'required|exists:transportations,id',
            'date' => 'required|date',
            'time_slot' => 'nullable|string',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string', 
            'special_request' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            $transportation = Transportation::with('voucher')->findOrFail($validated['transportation_id']);
            
            // 1. Transaction
            $transactionNo = $this->generateTransactionNumber();
            
            $unpaidStatusId = TransactionStatus::unpaid();
            if (!$unpaidStatusId) {
                 // Fallback if null, though unlikely if seeded
                 $unpaidStatusId = 1; 
            }

            $transaction = new Transaction([
                'transactionNumber' => $transactionNo,
                'userId' => $user ? $user->id : null, 
                'transactionStatusId' => $unpaidStatusId,
                'orderDate' => now(),
                'paymentMethod' => 'N/A', 
                'unitPrice' => $transportation->voucher->price,
                'totalPrice' => $transportation->voucher->price, 
                'currency' => 'PHP', 
            ]);
            $transaction->save();

            // 2. Transaction Deal & Type
            $transactionType = TransactionType::where('transactionType', 'Transportation')->first();
            if(!$transactionType) {
                 $transactionType = new TransactionType(['transactionType' => 'Transportation']);
                 $transactionType->save();
            }
            
            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionType->id,
            ]);
            $transactionDeal->save();

            // 3. Transportation Detail
            $detail = new TransactionTransportationDetail([
                'transactionDealsId' => $transactionDeal->id,
                'transportationId' => $transportation->id,
                'voucherNo' => null, 
                'count' => 1,
                'consumedAt' => $validated['date'] . ($validated['time_slot'] ? ' ' . $validated['time_slot'] : ''),
            ]);
            $detail->save();

            // 4. Guest Information
            $guestInfo = new GuestInformation([
                'transactionId' => $transaction->id,
                'fullName' => $validated['first_name'] . ' ' . $validated['last_name'],
                'email' => $validated['email'],
                'mobileNo' => $validated['phone'],
                // 'specialRequest' => $validated['special_request'], // Not in fillable of GuestInformation, might belong to Transaction?
            ]);
            $guestInfo->save();
            
            // Save special request to transaction if needed
            if($validated['special_request']) {
                $transaction->specialRequest = $validated['special_request'];
                $transaction->save();
            }

            DB::commit();

            return redirect()->route('customer.transportation.payment', ['id' => Crypt::encryptString($transaction->id)]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['msg' => 'Error processing checkout: ' . $e->getMessage()]);
        }
    }

    public function payment($id)
    {
        try {
            $decryptedId = Crypt::decryptString($id);
            $transaction = Transaction::with(['transactionDeal.transactionTransportationDetail.transportation.voucher.images', 'transactionDeal.transactionTransportationDetail.transportation.transportationCategory'])->findOrFail($decryptedId);
            
            $detail = TransactionTransportationDetail::where('transactionDealsId', $transaction->transactionDeal->first()->id)->first();
             
             $transportation = $detail->transportation;
             $date = $detail->consumedAt;
             
             $dateTime = new \DateTime($date);
             $dateOnly = $dateTime->format('Y-m-d');
             $timeSlot = $dateTime->format('H:i:s');
             
            return view('customer.transportation.payment', [
                'transaction' => $transaction,
                'transportation' => $transportation,
                'date' => $dateOnly,
                'timeSlot' => $timeSlot != '00:00:00' ? $timeSlot : null,
                'masaya' => app(\App\Services\MasayaServices::class), 
                'masayaPoints' => 0, 
                'profile' => [], 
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
                    'authorization' => 'Basic '.base64_encode(env('MAYA_PK')),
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
        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $paidStatus = TransactionStatus::where('transactionStatus', 'Paid')->first();
            $transaction->transactionStatusId = $paidStatus->id;
            $transaction->paymentMethod = 'Credit Card'; 
            $transaction->save();
        }
        return redirect()->route('customer.transportation.list')->with('success', 'Payment Successful! Booking Confirmed.');
    }

    public function paymentFailed($id)
    {
         return redirect()->route('customer.transportation.payment', ['id' => $id])->with('response', ['message' => 'Validation Error', 'errors' => [['Payment Failed or Cancelled.']]]); 
    }

    private function generateTransactionNumber()
    {
        $currentYear = date('Y');
        $count = Transaction::whereYear('created_at', $currentYear)->count();
        return 'MTI-' . $currentYear . '-' . sprintf('%04d', $count + 1);
    }
}
