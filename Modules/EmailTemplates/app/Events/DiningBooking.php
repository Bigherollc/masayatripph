<?php

namespace Modules\EmailTemplates\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DiningBooking
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $user, $transaction, $emailData;
    /**
     * Create a new event instance.
     */
    public function __construct($user, $transaction, $emailData)
    {
        $this->user = $user;
        $this->transaction = $transaction;
        $this->emailData = $emailData;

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
