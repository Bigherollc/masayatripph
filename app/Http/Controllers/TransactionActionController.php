<?php

namespace App\Http\Controllers;

use App\Actions\CancelTransactionAction;
use App\Actions\ConfirmTransactionAction;
use App\Models\Customer;
use App\Models\Transaction;
use App\Services\MasayaPointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TransactionActionController extends Controller
{
    public function confirm($id,ConfirmTransactionAction $action)
    {
        $action->execute($id);
        return redirect()->back();
    }

    public function handleAirwallex(Request $request)
    {
        // Get raw body
        $payload = $request->getContent();
        $data = json_decode($payload, true);

        // Forward headers if needed
        // $headers = [
        //     'Content-Type' => 'application/json',
        //     'X-Airwallex-Signature' => $request->header('x-airwallex-signature') ?? '',
        // ];

        // Forward webhook for logging/debugging
        // Http::withHeaders($headers)
        //     ->post('https://webhook.site/6eb006cc-694e-4eb1-ac47-1b29f26cac73', $payload);

        // Process webhook
        if (!empty($data['name']) && $data['name'] === 'payment_intent.succeeded') {
            $object = $data['data']['object'] ?? null;

            if ($object && isset($object['amount'])) {
                $amount = $object['amount']; // e.g. 5280
                $points = floor($amount / 50); // credit rule

                $transaction = Transaction::with('user')->where('intentId', $object['id'])->first();

                if($transaction){
                    MasayaPointService::setPoints($transaction->userId, $points);
                    $customer = Customer::where('userId', $transaction->userId)->first();

                    $customer->masaya_points += $points;
                    $customer->save();
                }
            }
        }

        return response()->json([
            'status' => 'processed',
        ]);
    }

    public function cancel($id,CancelTransactionAction $action)
    {
        $action->execute($id);
        return redirect()->back();
    }
}
