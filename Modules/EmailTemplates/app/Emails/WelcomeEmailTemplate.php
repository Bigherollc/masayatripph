<?php

namespace Modules\EmailTemplates\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class WelcomeEmailTemplate extends Mailable
{
    use Queueable, SerializesModels;

    public $user_name, $website_link;
    public function __construct($user_name, $website_link)
    {
        $this->user_name = $user_name;
        $this->website_link = $website_link;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->view('emailtemplates::emails.welcome_email');
    }
}
