<?php

namespace Modules\GeneralSetting\Livewire;

use App\Mail\TestMail;
use App\Models\GeneralSetting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Modules\GeneralSetting\Http\Traits\MiscTrait;

class EmailSetting extends Component
{
    use MiscTrait;
    public $mail_host, $mail_port, $mail_username, $mail_password, $mail_encryption, $mail_from_address, $mail_from_name;
    public $email_to, $email_subject, $email_content;
    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'email_setting')->first();

        if ($generalSetting) {
            $payload = $generalSetting->payload;

            $this->mail_host = $payload['mail_host'] ?? '';
            $this->mail_port = $payload['mail_port'] ?? '';
            $this->mail_username = $payload['mail_username'] ?? '';

            // Decrypt mail_password safely with exception handling
            try {
                $this->mail_password = isset($payload['mail_password'])
                    ? $this->maskString(Crypt::decryptString($payload['mail_password']))
                    : '';
            } catch (DecryptException $e) {
                // Log the error or fallback to an empty string if decryption fails
                Log::error('Mail password decryption failed: ' . $e->getMessage());
                $this->mail_password = '';
            }

            $this->mail_encryption = $payload['mail_encryption'] ?? '';
            $this->mail_from_address = $payload['mail_from_address'] ?? '';
            $this->mail_from_name = $payload['mail_from_name'] ?? '';
        }
    }
    public function store()
    {
        $this->validate([
            'mail_host' => 'required|string',
            'mail_port' => 'required|numeric',
            'mail_username' => 'required|string',
            'mail_password' => 'required|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|string',
            'mail_from_name' => 'required|string',
        ]);

        $mailSetting = GeneralSetting::firstOrNew(['category' => 'email_setting']);
        $payload = $mailSetting->payload ?? [];

        $payload['mail_host'] = $this->mail_host;
        $payload['mail_port'] = $this->mail_port;
        $payload['mail_username'] = $this->mail_username;

        if (!str_contains($this->mail_password, "***")) {
            $payload['mail_password'] = Crypt::encryptString($this->mail_password);
        }
        // $payload['mail_password'] = $this->mail_password;
        $payload['mail_encryption'] = $this->mail_encryption;
        $payload['mail_from_address'] = $this->mail_from_address;
        $payload['mail_from_name'] = $this->mail_from_name;

        $mailSetting->payload = $payload;

        $mailSetting->save();

        app()->getProvider(\Modules\GeneralSetting\Providers\GeneralSettingServiceProvider::class)->updateEmailSetting();
        // dd(vars: config('mail.mailers.smtp'));
        session()->flash('success', "Setting updated successfully.");
    }

    public function sendTestEmail()
    {
        try {
            $this->validate([
                'email_to' => 'required|email',
                'email_subject' => 'required|string',
                'email_content' => 'required|string',
            ]);
            Mail::to($this->email_to)->send(new TestMail($this->email_content, $this->email_subject));
            session()->flash('success-email', "You successfully sent an test email.");
        } catch (\Exception $e) {
            //throw $th;
            session()->flash('error-email', "Something went wrong." . $e->getMessage());
        }


    }

    public function render()
    {
        return view('generalsetting::livewire.email_setting', [
            'pageType' => 'withHeader',
        ]);
    }
}
