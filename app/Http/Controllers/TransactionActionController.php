<?php

namespace App\Http\Controllers;

use App\Actions\CancelTransactionAction;
use App\Actions\ConfirmTransactionAction;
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
        // Get raw body (important for webhooks)
        $payload = $request->getContent();

        // Forward headers if needed
        $headers = [
            'Content-Type' => 'application/json',
            'X-Airwallex-Signature' => $request->header('x-airwallex-signature') ?? '',
        ];

        // Send POST request to your webhook
        $response = Http::withHeaders($headers)
            ->post('https://webhook.site/6eb006cc-694e-4eb1-ac47-1b29f26cac73', $payload);

        return response()->json([
            'status' => 'forwarded',
            'webhook_response_status' => $response->status(),
        ]);
    }

    public function cancel($id,CancelTransactionAction $action)
    {
        $action->execute($id);
        return redirect()->back();
    }
}
