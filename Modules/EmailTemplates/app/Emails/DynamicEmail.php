<?php

namespace Modules\EmailTemplates\Emails;

use App\Models\EmailTemplate;
use App\Models\EmailTemplateVariable;
use App\Models\GeneralSetting;
use App\Services\StorageService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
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
        $this->data         = $data;
        $this->user         = $user;
    }

    public static function replaceTags($content, $data, $tags)
    {
        // Mapping from DB: [Tag] => variable_value
        $databaseTags = EmailTemplateVariable::pluck('variable_value', 'variable_key')->toArray();

        foreach ($tags as $tag => $defaultValue) {
            if ($tag === '[QrCode]') {
                continue;
            }
            $value = $defaultValue;
            $mapKey = $databaseTags[$tag] ?? null;

            if ($mapKey) {
                // 1. Try exact match
                if (isset($data[$mapKey])) {
                    $value = $data[$mapKey];
                }
                // 2. Try camelCase → snake_case
                elseif (isset($data[self::camelToSnake($mapKey)])) {
                    $value = $data[self::camelToSnake($mapKey)];
                }
                // 3. Try snake_case → camelCase
                elseif (isset($data[self::snakeToCamel($mapKey)])) {
                    $value = $data[self::snakeToCamel($mapKey)];
                }
                // 4. Try PascalCase → snake_case
                elseif (isset($data[self::camelToSnake(lcfirst($mapKey))])) {
                    $value = $data[self::camelToSnake(lcfirst($mapKey))];
                }
            }
            // fallback (direct tag match)
            elseif (isset($data[$tag])) {
                $value = $data[$tag];
            }

            // Replace the placeholder in HTML content
            $content = str_replace($tag, $value, $content);
        }

        return $content;
    }

    public static function camelToSnake($string)
    {
        return strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $string));
    }

    public static function snakeToCamel($string)
    {
        return lcfirst(str_replace('_', '', ucwords($string, '_')));
    }


    /**
     * Build the message.
     */
    public function build(): ?self
    {
        try {
            \Log::info('Building dynamic email', [
                'template_key' => $this->template_key,
                'user' => $this->user,
                'data' => $this->data
            ]);

            $emailTemplatesTags = EmailTemplateVariable::where('global', true)
                ->pluck('variable_value', 'variable_key')
                ->toArray();

            $emailTemplatesTags['[Client Name]'] = $this->user->firstName;

            $template      = EmailTemplate::where("template_key", $this->template_key)->first();

            if (!$template) {
                \Log::error('Email template not found', ['template_key' => $this->template_key]);
                return null;
            }

            \Log::info('Found email template', ['template' => $template]);

            try {
                $footerSetting = GeneralSetting::where('category', 'footer_setting')->first();
                $siteSetting   = GeneralSetting::where('category', 'site_settings')->first();
            } catch (\Exception $e) {
                \Log::warning('GeneralSetting table not found, using defaults', ['error' => $e->getMessage()]);
                $footerSetting = null;
                $siteSetting = null;
            }

            $fbLink        = "https://www.facebook.com/";
            $instagramLink = "https://www.instagram.com/";
            $linkedinLink  = "https://www.linkedin.com/";
            $credits       = "&copy; " . date('Y') . " Masaya Trip PH. All Rights Reserved.";
            $companyLogo   = "";
            $companyName   = "Masaya Trip PH";

            if ($siteSetting && isset($siteSetting->payload['header_light_logo']) && $siteSetting->payload['header_light_logo'] !== null) {
                try {
                    $companyLogo = StorageService::getTemporaryUrl($siteSetting->payload['header_light_logo']);
                } catch (\Exception $e) {
                    \Log::warning('Failed to get company logo URL', ['error' => $e->getMessage()]);
                    $companyLogo = "";
                }
                $companyName = $siteSetting?->payload['site_name'] ?? "Masaya Trip PH";
            }

            if ($footerSetting && isset($footerSetting->payload)) {
                $payload       = $footerSetting->payload;
                $fbLink        = $payload['social_facebook'] ?? $fbLink;
                $instagramLink = $payload['social_instagram'] ?? $instagramLink;
                $linkedinLink  = $payload['social_linkedin'] ?? $linkedinLink;
                $credits       = $payload['credits_webpage'] ?? $credits;
            }

            $this->data = array_merge([
                'website_name'  => env('APP_NAME'),
                'support_email' => env('SUPPORT_EMAIL'),
            ], $this->data);

            $subject = $this->replaceTags($template->subject, $this->data, $emailTemplatesTags);
            $body    = $this->replaceTags($template->content, $this->data, $emailTemplatesTags);

            if (isset($this->data['qr_code'])) {
                $qrCodeImage = '<img src="' . $this->data['qr_code'] . '" width="300" height="300" alt="QR Code">';
                $body = str_replace('[QrCode]', $qrCodeImage, $body);
            }

            \Log::info('Processed email content', [
                'subject' => $subject,
                'body_length' => strlen($body)
            ]);

            $htmlContent = "
        <div style='font-family: Arial, sans-serif; max-width: 800px; margin: auto;'>
            <div style='background: #f1f1f1; padding: 15px; text-align: center;'>
                <img src='" . $companyLogo . "' alt='Company Logo' style='max-width: 150px;'><br>
                <h2>$companyName</h2>
            </div>
            <div style='padding: 20px;'>
                $body
            </div>
            <div style='background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #666;'>
                <p>Follow us:</p>
                <a href=$fbLink style='margin: 0 10px;'>Facebook</a>
                <a href=$instagramLink style='margin: 0 10px;'>Twitter</a>
                <a href=$linkedinLink style='margin: 0 10px;'>LinkedIn</a>
                <p>$credits</p>
            </div>
        </div>";
            \Log::info('success sending email!');
            return $this->subject($subject)
                ->html($htmlContent);
        } catch (\Throwable $th) {
            \Debugbar::addMessage("dynamic email:" . $th->getMessage());
            Log::error("dynamic email:" . $th->getMessage());
            return null;
        }
    }
}
