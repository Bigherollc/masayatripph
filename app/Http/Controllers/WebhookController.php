<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handleWebhook(Request $request, $status)
    {
        // Retrieve the webhook payload from the request
        $data = $request->all();

        // Log the data for now (you can replace this with your own processing logic)
        Log::info('Webhook data received:', $data);

        // Call a method to process the webhook data (queue it, save it to DB, etc.)
        $this->queueWebhookNotificationData($data);

        // Return a response indicating the webhook was processed
        return response()->json([
            'webhookDataProcessed' => $status,
        ]);
    }

    private function queueWebhookNotificationData($data)
    {
        // TODO: Implement the actual logic to process the webhook data
        // i.e., Idempotency, DB updates, fulfillment flow, etc.
        
        // Log the data for now (to simulate the processing step)
        Log::info('Queue data for processing:', $data);

        // Example of Idempotency: Check if the event ID has already been processed.
        // if (isset($data['event_id'])) {
        //     $existingEvent = DB::table('webhook_events')
        //         ->where('event_id', $data['event_id'])
        //         ->first();

        //     if ($existingEvent) {
        //         Log::info('Event already processed, skipping.', ['event_id' => $data['event_id']]);
        //         return;
        //     }
        // }

        // // Insert the event into the database to track it
        // DB::table('webhook_events')->insert([
        //     'event_id' => $data['event_id'],
        //     'payload' => json_encode($data),
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);

        Log::info('Webhook data queued successfully.');
    }
}
