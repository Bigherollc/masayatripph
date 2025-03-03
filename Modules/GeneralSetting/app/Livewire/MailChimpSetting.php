<?php

namespace Modules\GeneralSetting\Livewire;

use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class MailChimpSetting extends Component
{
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

    }

    public function render()
    {
        return view('generalsetting::livewire.email_setting', [
            'pageType' => 'withHeader',
        ]);
    }
}
