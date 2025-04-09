<?php

namespace App\Services;

use Chatify\Facades\ChatifyMessenger;
use Illuminate\Support\Facades\Log;

class CustomChatify extends ChatifyMessenger{

    // public function messageCard($data, $renderDefaultCard = false)
    // {
    //     //...
    //     Log::info("Rendering message card for data: ", $data);
    // }
    // public function sendMessage($data)
    // {
    //     //...
    //     Log::info("Sending message: ", $data);
    // }
    // public function seen($data)
    // {
    //     //...
    //     Log::info("Marking message as seen: ", $data);
    // }
    // public function deleteMessage($data)
    // {
    //     //...
    //     Log::info("Deleting message: ", $data);
    // }
}