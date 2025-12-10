<?php

namespace App\Http\Controllers;

use App\Actions\CancelTransactionAction;
use App\Actions\ConfirmTransactionAction;
use App\Models\Customer;
use App\Models\Transaction;
use App\Services\MasayaPointService;
use Modules\Preference\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
                    $transaction = Transaction::with('user')->where('intentId', $object['id'])->first();

                    if ($transaction) {
                        if ($transaction->transactionStatusId === 3) {
                            Log::info('Transaction already processed', ['intentId' => $object['id']]);
                            return response()->json(['status' => 'processed']);
                        }

                        // Update transaction status to PAID
                        $transaction->transactionStatusId = 3;

                        // Update transaction with actual paid amount from intent
                        if (isset($object['amount']) && isset($object['currency'])) {
                            $transaction->amountPaid = $object['amount'];
                            $transaction->currency = $object['currency'];
                        }
                        $transaction->save();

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
                                try {
                                    MasayaPointService::setPoints($transaction->user, $pointsCredited);

                                    // Mark points as credited
                                    $transaction->accumulatedMasayaPoints = $pointsCredited;
                                    $transaction->save();

                                    $customer = Customer::where('userId', $transaction->userId)->first();
                                    if ($customer) {
                                        $customer->masaya_points += $pointsCredited;
                                        $customer->save();
                                        Log::info('Points credited successfully', [
                                            'userId' => $transaction->userId,
                                            'points' => $pointsCredited,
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
                            }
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
