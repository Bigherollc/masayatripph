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
    public $contact_phone, $contact_location, $contact_email, $contact_website, $credits_webpage;
    public $social_links = [];

    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'footer_setting')->first();

        if ($generalSetting) {
            $payload = $generalSetting->payload;
            $this->contact_phone = $payload['contact_phone'] ?? '';
            $this->contact_location = $payload['contact_location'] ?? '';
            $this->contact_email = $payload['contact_email'] ?? '';
            $this->contact_website = $payload['contact_website'] ?? '';
            $this->credits_webpage = $payload['credits_webpage'] ?? '';
            $this->social_links = $payload['social_links'] ?? [];
        }
    }

    public function addSocialLink()
    {
        $this->social_links[] = ['name' => '', 'url' => ''];
    }

    public function removeSocialLink($index)
    {
        unset($this->social_links[$index]); // Remove the social link at the given index
    }

    /*
     * This function is used to update the order of the social media links.
     */
    public function updateOrder($newOrder)
    {
        $reorderedLinks = [];
    
        foreach ($newOrder as $index) {
            $reorderedLinks[] = $this->social_links[$index];
        }
    
        $this->social_links = $reorderedLinks;
    
        $generalSetting = GeneralSetting::firstOrNew(['category' => 'footer_setting']);
        $payload = $generalSetting->payload ?? [];
        $payload['social_links'] = $this->social_links;
        $generalSetting->payload = $payload;
        $generalSetting->save();

    }

    public function store()
    {
        
        $this->validate([
            'contact_phone' => 'required|string',
            'contact_location' => 'required|string',
            'contact_email' => 'required|string',
            'contact_website' => 'required|string',
            'credits_webpage' => 'required|string',
        ]);

        $mailSetting = GeneralSetting::firstOrNew(['category' => 'footer_setting']);
        $payload = $mailSetting->payload ?? [];

        $payload['contact_phone'] = $this->contact_phone;
        $payload['contact_location'] = $this->contact_location;
        $payload['contact_email'] = $this->contact_email;
        $payload['contact_website'] = $this->contact_website;
        $payload['credits_webpage'] = $this->social_linkedin;
        $payload['social_links'] = $this->social_links;

        $mailSetting->payload = $payload;

        $mailSetting->save();

        // dd(config('mail.mailers.smtp'));
        return redirect()->route('footer-setting')->with('success', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('generalsetting::livewire.footer_setting', [
            'pageType' => 'withHeader',
        ]);
    }
}
