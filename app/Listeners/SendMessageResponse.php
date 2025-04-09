<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Chatify\Facades\ChatifyMessenger as Chatify;

class SendMessageResponse
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MessageSent $event)
    {
        $apiKey = config('services.deepseek.key');
        $message = [
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $event->message['message'] . ' help me to answer this question',
                ],
            ],
            'model' => 'deepseek-chat',
        ];
        Log::info($message);
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => "Bearer {$apiKey}",
            ])->post('https://api.deepseek.com/chat/completions', $message);
    
            if ($response->successful()) {
                $completion = $response->json();
    
                if (isset($completion['choices']) && count($completion['choices']) > 0) {
                    $resultMessage = $completion['choices'][0]['message']['content'];
                    Log::info('DeepSeek API response', ['response111' => $completion]);
                    $message = Chatify::newMessage([
                        'from_id' => $event->message['to_id'],
                        'to_id' => $event->message['from_id'],
                        'body' => htmlentities(trim($resultMessage), ENT_QUOTES, 'UTF-8'),
                        'attachment' => null,
                    ]);
                    $messageData = Chatify::parseMessage($message);
                    Chatify::push("private-chatify.".$event->message['from_id'], 'messaging', [
                        'from_id' => $event->message['to_id'],
                        'to_id' => $event->message['from_id'],
                        'message' => Chatify::messageCard($messageData, true)
                    ]);
                    return $resultMessage;
                } else {
                    Log::error('No choices found in response', ['response222' => $completion]);
                    return 'No message found in response.';
                }
            } else {
                Log::error('DeepSeek API error', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
                return 'Error: ' . $response->status();
            }
        } catch (\Exception $e) {
            Log::error('Exception occurred', ['message' => $e->getMessage()]);
            return 'An error occurred: ' . $e->getMessage();
        }
    }
}
