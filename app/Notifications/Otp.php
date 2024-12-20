<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Otp extends Notification
{
    use Queueable;

    private $otp;
    private $emailBody;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($otp, $emailBody)
    {
        $this->otp = $otp;
        $this->emailBody = $emailBody;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                ->subject($this->emailBody['subject'])
                ->line($this->emailBody['body'])
                ->line($this->otp)
                ->line('If you did not initiate this action or need further assistance, please contact our support team immediately.');  
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
