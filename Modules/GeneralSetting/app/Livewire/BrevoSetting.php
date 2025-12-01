<?php

namespace Modules\GeneralSetting\Livewire;

use App\Models\GeneralSetting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;
use Log;
use Modules\GeneralSetting\Http\Traits\MiscTrait;

class BrevoSetting extends Component
{
    use MiscTrait;
    public $brevo_api_key;
    // public $brevo_list_id;

    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'brevo_setting')->first();
        if ($generalSetting) {
            $payload = $generalSetting->payload;

            // Safely decrypt brevo_api_key with exception handling
            try {
                $this->brevo_api_key = isset($payload['brevo_api_key'])
                    ? $this->maskString(Crypt::decryptString($payload['brevo_api_key']))
                    : '';
            } catch (DecryptException $e) {
                // Log the error or handle the failure gracefully
                Log::error('Brevo API key decryption failed: ' . $e->getMessage());
                $this->brevo_api_key = '';  // Default to empty string if decryption fails
            }

            // $this->brevo_list_id = $payload['brevo_list_id'] ?? '';
        }
    }

    public function store()
    {
        $this->validate([
            'brevo_api_key' => 'required|string',
            // 'brevo_list_id' => 'required|numeric'
        ]);

        $brevoSetting = GeneralSetting::firstOrNew(['category' => 'brevo_setting']);
        $payload = $brevoSetting->payload ?? [];

        if (!str_contains($this->brevo_api_key, "***")) {
            $payload['brevo_api_key'] = Crypt::encryptString($this->brevo_api_key);
        }

        // $payload['brevo_list_id'] = $this->brevo_list_id;

        $brevoSetting->payload = $payload;

        $brevoSetting->save();

        return redirect()->route('brevo-setting')->with('success', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('generalsetting::livewire.brevo_setting');
    }
}
