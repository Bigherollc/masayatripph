<?php

namespace Modules\EmailTemplates\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HotelBooking
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $user, $transaction, $hotel, $transactionDetails;
    /**
     * Create a new event instance.
     */
    public function __construct($user, $transaction, $hotel, $transactionDetails)
    {
        $this->user = $user;
        $this->transaction = $transaction;
        $this->hotel = $hotel;
        $this->transactionDetails = $transactionDetails;
    }

    /**
     * Get the channels the event should be broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
