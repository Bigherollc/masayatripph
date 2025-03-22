<?php

namespace Modules\EmailTemplates\Emails;

use App\Models\EmailTemplate;
use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;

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
        $siteSetting = GeneralSetting::where('category', 'site_settings')->first();
        $subject = $this->replaceTags($template->subject, $this->data);
        $body = $this->replaceTags($template->content, $this->data);

        $htmlContent = "
        <div style='font-family: Arial, sans-serif; max-width: 800px; margin: auto;'>
            <div style='background: #F614CD; color: white; padding: 15px; text-align: center;'>
                <img src='" . Storage::disk('wasabi')->temporaryUrl($siteSetting->payload['header_light_logo'], now()->addMinutes(30)) . "' alt='Company Logo' style='max-width: 150px;'><br>
                <h2>Masaya Trip PH</h2>
            </div>
            <div style='padding: 20px;'>
                $body
            </div>
            <div style='background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #666;'>
                <p>Follow us:</p>
                <a href='https://facebook.com/company' style='margin: 0 10px;'>Facebook</a>
                <a href='https://twitter.com/company' style='margin: 0 10px;'>Twitter</a>
                <a href='https://linkedin.com/company' style='margin: 0 10px;'>LinkedIn</a>
                <p>&copy; " . date('Y') . " Masaya Trip PH. All Rights Reserved.</p>
            </div>
        </div>";

        return $this->subject($subject)
            ->html($htmlContent);
    }
}
