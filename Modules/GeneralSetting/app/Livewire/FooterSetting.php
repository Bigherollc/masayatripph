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
    public $contact_phone, $contact_location, $contact_email, $contact_website, $social_facebook, $social_instagram, $social_linkedin, $credits_webpage;
    public $socialMediaLinks = [];

    public function mount()
    {
        $generalSetting = GeneralSetting::where('category', 'footer_setting')->first();

        if ($generalSetting) {
            $payload = $generalSetting->payload;
            $this->contact_phone = $payload['contact_phone'] ?? '';
            $this->contact_location = $payload['contact_location'] ?? '';
            $this->contact_email = $payload['contact_email'] ?? '';
            $this->contact_website = $payload['contact_website'] ?? '';
            $this->social_facebook = $payload['social_facebook'] ?? '';
            $this->social_instagram = $payload['social_instagram'] ?? '';
            $this->social_linkedin = $payload['social_linkedin'] ?? '';
            $this->credits_webpage = $payload['credits_webpage'] ?? '';
            $this->socialMediaLinks = $payload['socialMediaLinks'] ?? [];
        }
    }

    public function addSocialLink()
    {
        $this->socialMediaLinks[] = ['name' => '', 'url' => ''];
    }

    public function removeSocialLink($index)
    {
        unset($this->socialMediaLinks[$index]); // Remove the social link at the given index
    }

    /*
     * This function is used to update the order of the social media links.
     */
    public function updateOrder($newOrder)
    {
        $reorderedLinks = [];
    
        foreach ($newOrder as $index) {
            $reorderedLinks[] = $this->socialMediaLinks[$index];
        }
    
        $this->socialMediaLinks = $reorderedLinks;
    
        $generalSetting = GeneralSetting::firstOrNew(['category' => 'footer_setting']);
        $payload = $generalSetting->payload ?? [];
        $payload['socialMediaLinks'] = $this->socialMediaLinks;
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
            'social_facebook' => 'nullable|string',
            'social_instagram' => 'required|string',
            'social_linkedin' => 'required|string',
            'credits_webpage' => 'required|string',
        ]);

        $mailSetting = GeneralSetting::firstOrNew(['category' => 'footer_setting']);
        $payload = $mailSetting->payload ?? [];

        $payload['contact_phone'] = $this->contact_phone;
        $payload['contact_location'] = $this->contact_location;
        $payload['contact_email'] = $this->contact_email;
        $payload['contact_website'] = $this->contact_website;
        $payload['social_facebook'] = $this->social_facebook;
        $payload['social_instagram'] = $this->social_instagram;
        $payload['social_linkedin'] = $this->social_linkedin;
        $payload['credits_webpage'] = $this->social_linkedin;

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
