<?php

namespace Modules\EmailTemplates\Emails;

use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class DynamicEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $template_key, $data, $user;
    /**
     * Create a new message instance.
     */
    public function __construct($template_key, $data, $user)
    {
        $this->template_key = $template_key;
        $this->data = $data;
        $this->user = $user;
    }

    public static function replaceTags($content, $data)
    {
        foreach ($data as $key => $value) {
            $content = str_replace("[$key]", $value, $content);
        }
        return $content;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        $template = EmailTemplate::where("template_key", $this->template_key)->where('status', true)->first();

        $subject = $this->replaceTags($template->subject, $this->data);
        $body = $this->replaceTags($template->content, $this->data);

        return $this->subject($subject)
            ->html($body);
    }
}
