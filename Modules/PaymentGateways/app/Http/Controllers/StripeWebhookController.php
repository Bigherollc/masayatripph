<?php

namespace Modules\PaymentGateways\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Modules\PaymentGateways\Models\PaymentGateway;
use Modules\Hotels\Services\BookingService;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionActionHistory;
use App\Models\CancellationPolicy;
use App\Models\Room;

use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Event;

class StripeWebhookController extends Controller
{   
    public function handleWebhook(Request $request, BookingService $bookingService)
    {
        $stripe = PaymentGateway::where('gateway', 'stripe')->first();
        if($stripe){

            $credentials = json_decode($stripe->credentials);
       
            // Get the raw payload
            $payload = $request->getContent();
            $sigHeader = $request->header('Stripe-Signature');

            try {
                // Verify the webhook signature
                $event = Webhook::constructEvent(
                    $payload,
                    $sigHeader,
                    $credentials->webhook_secret
                );

                // Handle the event
                switch ($event->type) {
                    case 'payment_intent.succeeded':

                        $session = $event->data->object;
                        $transactionId = $session->metadata->transaction_id ?? null;

                        Log::info('Checkout session completed', [
                            'transaction_id' => $transactionId,
                            'session_id' => $session->id,
                        ]);

                        $transaction = Transaction::with('user')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($transactionId);

                        if($transaction){
                            
                            $bookingService->paid($transaction, $session->metadata->transaction_id ?? null, 'Stripe', $session->amount / 100,$session->currency);

                            Log::info('Successfully Booked!', [
                                'transaction' => $transaction
                            ]);
                        }

                        break;

                    default:
                        Log::warning('Unhandled event type', ['type' => $event->type]);
                }

                return response()->json(['status' => 'success']);
            } catch (\UnexpectedValueException $e) {
                Log::error('Invalid payload', ['error' => $e->getMessage()]);
                return response()->json(['status' => 'error'], 400);
            } catch (\Stripe\Exception\SignatureVerificationException $e) {
                Log::error('Invalid signature', ['error' => $e->getMessage()]);
                return response()->json(['status' => 'error', 'message' =>$e->getMessage()], 400);
            }
        }
    }
}
