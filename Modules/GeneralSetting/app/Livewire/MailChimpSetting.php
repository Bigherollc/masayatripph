<?php

namespace Modules\GeneralSetting\Livewire;

use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class MailChimpSetting extends Component
{
    public $mail_chimp_api_key, $mail_chimp_list_id;
    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'email_setting')->first();

        if ($generalSetting) {
            $payload = $generalSetting->payload;
            $this->mail_host = $payload['mail_chimp_api_key'] ?? '';
            $this->mail_port = $payload['mail_chimp_list_id'] ?? '';
        }
    }

    public function store() {
        $this->validate([
            'mail_chimp_api_key' => 'required|string',
            'mail_chimp_list_id' => 'required|string',
        ]);

        return redirect()->route('mail-chimp-setting')->with('success', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('generalsetting::livewire.mail_chimp', [
            'pageType' => 'withHeader',
        ]);
    }
}
