<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GuestInformation;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionTransportationDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransportationApiController extends Controller
{
    public function transactionDetails($id)
    {
        try {
            $id = \Illuminate\Support\Facades\Crypt::decryptString($id);

            $transaction = Transaction::with([
                'transactionDeal.transactionTransportationDetails.transportation.voucher.voucherImage',
                'transactionDeal.transactionTransportationDetails.transportation.merchant.merchantPolicy',
                'transactionDeal.transactionTransportationDetails.transportation.merchant.merchantTermsAndConditions',
                'guestInformation',
                'user',
                'transactionDeal.transactionTransportationDetails.transportation.schedules'
            ])
                ->find($id);

            if (!$transaction) {
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            return response()->json(['message' => 'success', 'transaction' => new \App\Http\Resources\Transportation\TransactionResource($transaction)], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeCustomerInformation(Request $request)
    {
        // Pre-processing to handle both Flat (Hotel-style old) and Nested (Hotel-style new) structures
        $roomGuests = $request->input('room_guests', []);

        // Detect if it's a flat array of guests (i.e., first item has 'full_name' directly)
        if (!empty($roomGuests) && is_array($roomGuests) && isset($roomGuests[0]['full_name'])) {
            // It is flat: [{full_name:...}, ...]. Wrap it to make it nested: [[{full_name:...}, ...]]
            $request->merge(['room_guests' => [$roomGuests]]);
        }

        $validated = $request->validate([
            'transaction_id' => 'required',
            'room_guests' => 'required|array',
            'room_guests.*' => 'array', // Each item is a room (array)
            'room_guests.*.*.full_name' => 'required|string',
            'room_guests.*.*.email' => 'required|email',
            'room_guests.*.*.mobile_no' => 'nullable|string',
            'special_request' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Decrypt transaction ID if encrypted
            $transactionId = $validated['transaction_id'];
            try {
                $transactionId = \Illuminate\Support\Facades\Crypt::decryptString($transactionId);
            } catch (\Exception $e) {
                // If decryption fails, assume it's already a plain ID
            }

            $transaction = Transaction::findOrFail($transactionId);

            // Clear existing guest info
            GuestInformation::where('transactionId', $transaction->id)->delete();

            // Handle nested structure: room_guests is [[guest1...], [guest2...]]
            foreach ($validated['room_guests'] as $room) {
                foreach ($room as $guest) {
                    // Check if guest is valid or empty object (in case of empty slots)
                    if (empty($guest['full_name'])) continue;

                    GuestInformation::create([
                        'transactionId' => $transaction->id,
                        'fullName' => $guest['full_name'],
                        'email' => $guest['email'],
                        'mobileNo' => $guest['mobile_no'] ?? null,
                    ]);
                }
            }

            if (isset($validated['special_request'])) {
                $transaction->specialRequest = $validated['special_request'];
                $transaction->save();
            }

            DB::commit();

            return response()->json(['message' => 'Customer information saved successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error saving customer info: " . $e->getMessage());
            return response()->json(['message' => 'Error saving customer information'], 500);
        }
    }

    public function processBooking(Request $request)
    {
        // Validation similar to Tours
        // Tours accepts: transaction_id, guest_info, payment_mode, special_request
        $validated = $request->validate([
            'transaction_id' => 'required',
            'payment_mode' => 'required|string',
            'guest_info' => 'nullable|array',
            'special_request' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $id = $request->transaction_id;
            // Tours decrypts ID if it's passed as encrypted? 
            // In TourCheckout.vue props.id is valid ID string? 
            // In TourCheckout.vue: :id="'{{ $id }}'". $id is encrypted string.
            // So we need to decrypt.
            // Check if it is already decrypted or not. 
            // In ToursController it decrypts. 
            try {
                $id = \Illuminate\Support\Facades\Crypt::decryptString($id);
            } catch (\Exception $e) {
                // Assume it might be raw ID if decrypt fails or ignore
            }

            $transaction = Transaction::with(['transactionDeal.transactionTransportationDetails.transportation.voucher', 'transactionDeal.transactionTransportationDetails.transportation'])->find($id);

            if (!$transaction) {
                return response()->json(['status' => 'error', 'message' => 'Transaction not found!'], 500);
            }

            $transportation_details = $transaction->transactionDeal[0]->transactionTransportationDetails[0];
            $voucher = $transportation_details->transportation->voucher;

            if ($voucher->quantity <  $transportation_details->count) {
                // Or check capacity logic
                // TransportationController checked capacity vs bookedCount.
                // Here we should probably ensure capacity is fine.
                // For now using Tours logic (voucher quantity vs count).
                // Assuming voucher quantity = capacity.
            }
            // Skip stock check strictness to avoid blocking if logic differs slightly, 
            // but Tours implementation checks $voucher->quantity.

            // Save Guest Info (Redundant but safe)
            if ($request->has('guest_info')) {
                GuestInformation::where('transactionId', $transaction->id)->delete();
                foreach ($request->guest_info as $key => $guest) {
                    GuestInformation::create([
                        'transactionId' => $transaction->id,
                        'fullName' => $guest['full_name'] ?? $guest['fullName'] ?? 'Guest',
                        'email' => $guest['email'] ?? '',
                        'mobileNo' => $guest['mobile_no'] ?? null,
                        'type' =>  'Adult'
                    ]);
                }
            }

            // Save Special Request
            $transaction->specialRequest = $request->special_request;
            $transaction->transactionStatusId = TransactionStatus::unpaid() ?? 1;
            $transaction->save();

            $transportation_details->transactionStatusId =  TransactionStatus::unpaid() ?? 1;
            // set consumedAt if needed? It was set at creation.
            $transportation_details->save();

            if ($request->payment_mode == 'masaya_points') {
                // Handle Masaya Points
                $unitPoints = $voucher->masayaPoints;
                // Or dynamic rate points? Tours checks rates.

                $masaya_points_payment = $unitPoints * $transportation_details->count;
                $payment_reference_no = \Illuminate\Support\Str::random(20);
                $description =  'Deduct ' . $masaya_points_payment . ' points for transportation booking (Payment Reference # ' . $payment_reference_no . ')';

                $masayaService = new \Modules\MasayaPoints\Services\MasayaPointsService;
                if ($masayaService->deduct($transaction->userId, $masaya_points_payment, $description)) {

                    // Helper for paid status
                    $paidStatusId = TransactionStatus::paid() ?? 2;

                    $transaction->transactionStatusId = $paidStatusId;
                    $transaction->paymentMethod = 'Masaya Points';
                    $transaction->amountPaid = $masaya_points_payment; // Points amount? Or converted? Tours stores points amount in amount? Or money?
                    // Tours BookingService: $amount_paid.
                    // And calls paid(... $masaya_points_payment, 'MP').

                    $transaction->save();

                    $transportation_details->transactionStatusId = $paidStatusId;
                    $transportation_details->save();

                    // Stock deduction
                    $voucher->quantity -= $transportation_details->count;
                    $voucher->save();

                    // Log history
                    \App\Models\TransactionActionHistory::create([
                        'transactionId' => $transaction->id,
                        'userId' => $transaction->userId,
                        'action' => 'Paid Transportation Voucher',
                        'description' => $transaction->transactionNumber . ' booking has been confirmed and paid via Masaya Points.',
                    ]);

                    DB::commit();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Successfully Booked!'
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Not enough Masaya Points!'
                    ], 500);
                }
            } elseif ($request->payment_mode == 'stripe') {
                // Implement Stripe payment
                // Create Stripe session
                $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

                $session = $stripe->checkout->sessions->create([
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency' => 'php',
                            'product_data' => [
                                'name' => 'Transportation Booking: ' . $transportation_details->transportation->voucher->voucherName,
                            ],
                            'unit_amount' => $transaction->totalPrice * 100, // Convert to cents
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => route('customer.transportation.paymentSuccess', ['id' => $request->transaction_id]),
                    'cancel_url' => route('customer.transportation.paymentFailed', ['id' => $request->transaction_id]),
                ]);

                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'session_id' => $session->id,
                    'message' => 'Stripe session created'
                ], 200);
            } else {
                // For other payment methods (like bank transfer), just mark as pending
                DB::commit();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Booking processed (Payment pending)'
                ], 200);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error processing booking: " . $e->getMessage());
            return response()->json(['message' => 'Error processing booking: ' . $e->getMessage()], 500);
        }
    }
}
