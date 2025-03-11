<?php

namespace Modules\GeneralSetting\Livewire;

use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Modules\GeneralSetting\Http\Traits\MiscTrait;

class BrevoSetting extends Component
{
    use MiscTrait;
    public $brevo_api_key;

    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'brevo_setting')->first();
        if ($generalSetting) {
            $payload = $generalSetting->payload;
            $this->brevo_api_key = isset($payload['brevo_api_key'])
                ? $this->maskString(Crypt::decryptString($payload['brevo_api_key']))
                : '';
        }
    }

    public function store()
    {
        $this->validate([
            'brevo_api_key' => 'required|string'
        ]);

        $brevoSetting = GeneralSetting::firstOrNew(['category' => 'brevo_setting']);

        if (isset($payload['brevo_api_key']) && !str_contains($this->brevo_api_key, "***")) {
            $payload['brevo_api_key'] = Crypt::encryptString($this->brevo_api_key);
        }

        $brevoSetting->payload = $payload;

        $brevoSetting->save();

        return redirect()->route('brevo-setting')->with('success', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('generalsetting::livewire.brevo_setting');
    }
}
