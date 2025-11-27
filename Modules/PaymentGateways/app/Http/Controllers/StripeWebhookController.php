<?php

namespace Modules\PaymentGateways\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Modules\PaymentGateway\Models\PaymentMethod;
use Modules\PaymentGateway\Models\PaymentMethodCredentials;
use Modules\PaymentGateways\Models\PaymentGateway;
use Modules\Hotels\Services\BookingService as HotelBookingService;
use Modules\Tours\Services\BookingService as TourBookingService;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionActionHistory;
use App\Models\CancellationPolicy;
use App\Models\Room;

use Stripe\Stripe;
use Stripe\StripeClient;
use Stripe\Webhook;
use Stripe\Event;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
//        $stripe = PaymentGateway::where('gateway', 'stripe')->first();
//
//            $credentials = json_decode($stripe->credentials);
        $pm = PaymentMethod::with('paymentMethodCredentials')->where('method', 'Stripe')->first();
        $pmc = PaymentMethodCredentials::where('payment_method_id', $pm->id)->latest()->first();
        $credentials = json_decode($pmc?->credentials);
            $whSecret = $credentials->STRIPE_WEB_HOOK_SECRET;
            // Get the raw payload
            $payload = $request->getContent();
            $sigHeader = $request->header('Stripe-Signature');

            try {
                // Verify the webhook signature
                $event = Webhook::constructEvent(
                    $payload,
                    $sigHeader,
                    $whSecret
                );

                // Handle the event
                switch ($event->type) {
                    case 'payment_intent.succeeded':

                        $session = $event->data->object;
                        $transactionId = $session->metadata->transaction_id ?? null;
                        $type = $session->metadata->type ?? null;

                        Log::info('Checkout session completed', [
                            'transaction_id' => $transactionId,
                            'type' => $type,
                            'session_id' => $session->id,
                        ]);

                        if($type == 'hotels'){

                            $transaction = Transaction::with('user')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($transactionId);

                            if($transaction){

                                (new HotelBookingService)->paid($transaction, $transactionId, 'Stripe', $session->amount / 100,$session->currency);

                                Log::info('Successfully Booked!', [
                                    'transaction' => $transaction
                                ]);
                            }
                        } else if($type == 'tours'){

                            $transaction = Transaction::with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher')->find($transactionId);

                            if($transaction){

                                $travel_package_details = $transaction->transactionDeal[0]->transactionTravelPackageDetail[0];
                                $voucher = $travel_package_details->travelPackage->voucher;

                                (new TourBookingService)->paid($transaction,$voucher,$travel_package_details, $transactionId, 'Stripe', $session->amount / 100,$session->currency);

                                Log::info('Successfully Booked!', [
                                    'transaction' => $transaction
                                ]);
                            }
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
