<?php

namespace Modules\Hotels\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class GroupRatesNotification extends Notification
{
    use Queueable;

    private $details;

    /**
     * Create a new notification instance.
     *
     * @param array $details
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {   
        return (new MailMessage)
            ->subject($this->details['subject'])
            ->line('Event Group Name: ' . $this->details['group'])
            ->line('Contact Persons Full Name: ' . $this->details['name'])
            ->line('Email Address: ' . $this->details['email'])
            ->line('Phone Number: ' . $this->details['phone'])
            ->line('Destination: ' . $this->details['destination'])
            ->line('Dates: ' . $this->details['dates'])
            ->line('Rooms: ' . $this->details['rooms'])
            ->line('Adults: ' . $this->details['adults'])
            ->line('Childrens: ' . $this->details['childrens']);
    }
}
