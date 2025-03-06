<?php

namespace Modules\GeneralSetting\Livewire;

use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Modules\GeneralSetting\Http\Traits\MiscTrait;

class FooterSetting extends Component
{
    use MiscTrait;
    public $mail_host, $mail_port, $mail_username, $mail_password, $mail_encryption, $mail_from_address, $mail_from_name;

    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'footer_setting')->first();

        if ($generalSetting) {
            $payload = $generalSetting->payload;
            $this->mail_host = $payload['mail_host'] ?? '';
            $this->mail_port = $payload['mail_port'] ?? '';
            $this->mail_username = $payload['mail_username'] ?? '';
            $this->mail_password = isset($payload['mail_password'])
                ? $this->maskString(Crypt::decryptString($payload['mail_password']))
                : '';
            $this->mail_encryption = $payload['mail_encryption'] ?? '';
            $this->mail_from_address = $payload['mail_from_address'] ?? '';
            $this->mail_from_name = $payload['mail_from_name'] ?? '';
        }
    }
    public function store()
    {
        $this->validate([
            'mail_host' => 'required|string',
            'mail_port' => 'required|string',
            'mail_username' => 'required|string',
            'mail_password' => 'required|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|string',
            'mail_from_name' => 'required|string',
        ]);

        $mailSetting = GeneralSetting::firstOrNew(['category' => 'footer_setting']);
        $payload = $mailSetting->payload ?? [];

        $payload['mail_host'] = $this->mail_host;
        $payload['mail_port'] = $this->mail_port;
        $payload['mail_username'] = $this->mail_username;

        if (isset($payload['mail_password']) && !str_contains($this->mail_password, "***")) {
            $payload['mail_password'] = Crypt::encryptString($this->mail_password);
        }

        // $payload['mail_password'] = $this->mail_password;
        $payload['mail_encryption'] = $this->mail_encryption;
        $payload['mail_from_address'] = $this->mail_from_address;
        $payload['mail_from_name'] = $this->mail_from_name;

        $mailSetting->payload = $payload;

        $mailSetting->save();

        app()->getProvider(\Modules\GeneralSetting\Providers\GeneralSettingServiceProvider::class)->updateEmailSetting();
        // dd(config('mail.mailers.smtp'));
        return redirect()->route('email-setting')->with('success', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('generalsetting::livewire.footer_setting', [
            'pageType' => 'withHeader',
        ]);
    }
}
