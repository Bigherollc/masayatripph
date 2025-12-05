<?php

namespace App\Http\Controllers;

use App\Actions\CancelTransactionAction;
use App\Actions\ConfirmTransactionAction;
use App\Models\Customer;
use App\Models\Transaction;
use App\Services\MasayaPointService;
use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\Preference\Models\Currency;

class TransactionActionController extends Controller
{
    public function confirm($id, ConfirmTransactionAction $action)
    {
        $action->execute($id);
        return redirect()->back();
    }

    public function handleAirwallex(Request $request)
    {
        try {
            // Get raw body
            $payload = $request->getContent();
            Log::info('Airwallex webhook payload', ['payload' => $payload]);

            $data = json_decode($payload, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Airwallex webhook: Invalid JSON', [
                    'error' => json_last_error_msg(),
                    'raw_payload' => $payload,
                ]);
                return response()->json(['status' => 'invalid_json'], 400);
            }

            // Process webhook
            if (!empty($data['name']) && $data['name'] === 'payment_intent.succeeded') {
                $object = $data['data']['object'] ?? null;

                if ($object && isset($object['amount'])) {
                    $amount = $object['amount'];
                    $points = floor($amount / 50);

                    $transaction = Transaction::with('user')->where('intentId', $object['id'])->first();

                    $currency = $transaction->currency ?? 'PHP';
                    $currencyData = Currency::where('currency', 'PHP')->first();
                    if ($currency != 'PHP') {
                        $masayaServices = new MasayaServices;
                        $amount = $masayaServices->convertToPHPValue($amount);
                    }
                    if ($currencyData) {

                        if ($currencyData->currency_ratio > 0) {
                            $points = (int)($amount / $currencyData->currency_ratio);
                        }
                    }

                    if ($transaction) {
                        try {
                            MasayaPointService::setPoints($transaction->user, $points);

                            $customer = Customer::where('userId', $transaction->userId)->first();
                            if ($customer) {
                                $customer->masaya_points += $points;
                                $customer->save();
                                Log::info('Points credited successfully', [
                                    'userId' => $transaction->userId,
                                    'points' => $points,
                                ]);
                            } else {
                                Log::warning('No customer found for user', [
                                    'userId' => $transaction->userId,
                                ]);
                            }
                        } catch (\Throwable $e) {
                            Log::error('Error while crediting points', [
                                'error' => $e->getMessage(),
                                'trace' => $e->getTraceAsString(),
                                'userId' => $transaction->userId ?? null,
                            ]);
                        }
                    } else {
                        Log::warning('Transaction not found for intent', [
                            'intentId' => $object['id'] ?? null,
                        ]);
                    }
                } else {
                    Log::warning('Webhook object missing amount', ['object' => $object]);
                }
            } else {
                Log::info('Unhandled webhook event', ['event_name' => $data['name'] ?? 'unknown']);
            }

            return response()->json(['status' => 'processed']);
        } catch (\Throwable $e) {
            Log::error('Airwallex webhook exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['status' => 'error'], 500);
        }
    }

    public function cancel($id, CancelTransactionAction $action)
    {
        $action->execute($id);
        return redirect()->back();
    }
}
