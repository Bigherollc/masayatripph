<?php

namespace Modules\GeneralSetting\Livewire;

use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Modules\GeneralSetting\Http\Traits\MiscTrait;
use Spatie\Newsletter\Facades\Newsletter;

class MailChimpSetting extends Component
{
    use MiscTrait;
    public $mail_chimp_api_key, $mail_chimp_list_id;
    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'mailchimp_setting')->first();

        if ($generalSetting) {
            $payload = $generalSetting->payload;
            $this->mail_chimp_api_key = $this->maskString(Crypt::decryptString($payload['mail_chimp_api_key']) ?? '');
            $this->mail_chimp_list_id = $payload['mail_chimp_list_id'] ?? '';
        }
    }

    public function store()
    {
        $this->validate([
            'mail_chimp_api_key' => 'required|string',
            'mail_chimp_list_id' => 'required|string',
        ]);

        $newsletter = GeneralSetting::firstOrNew(['category' => 'mailchimp_setting']);
        $payload = $newsletter->payload ?? [];

        if (isset($payload['mail_chimp_api_key']) && !str_contains($this->mail_chimp_api_key, "***")) {
            $payload['mail_chimp_api_key'] = Crypt::encryptString($this->mail_chimp_api_key);
        }

        $payload['mail_chimp_list_id'] = $this->mail_chimp_list_id;

        $newsletter->payload = $payload;

        $newsletter->save();
        app()->getProvider(\Modules\GeneralSetting\Providers\GeneralSettingServiceProvider::class)->updateMailChimpSetting();
        return redirect()->route('mail-chimp-setting')->with('success', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('generalsetting::livewire.mail_chimp', [
            'pageType' => 'withHeader',
        ]);
    }
}
