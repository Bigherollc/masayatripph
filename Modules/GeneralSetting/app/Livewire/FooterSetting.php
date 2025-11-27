<?php

namespace Modules\GeneralSetting\Livewire;

use App\Models\GeneralSetting;
use App\Services\StorageService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\GeneralSetting\Http\Traits\MiscTrait;

class FooterSetting extends Component
{
    use MiscTrait, WithFileUploads;
    public $contact_phone, $contact_location, $contact_email, $contact_website, $credits_webpage;
    public $footer_custom_css, $footer_custom_js, $footer_custom_html;
    public $social_links = [];
    public $quick_links = [];
    public string $template_content = '';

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
            $this->quick_links = $payload['quick_links'] ?? [];
            $this->template_content = $payload['footer_markdown'] ?? '';

            $this->footer_custom_css = $generalSetting->footer_custom_css ?? '';
            $this->footer_custom_js = $generalSetting->footer_custom_js ?? '';
            $this->footer_custom_html = $generalSetting->footer_custom_html ?? '';
        }
    }

    public function updateFooterContent($content)
    {
        $this->template_content = $content;
    }

    /*
     * This function is used to update the social media link.
     */
    public function addSocialLink()
    {

        $this->social_links[] = ['name' => '', 'url' => '', 'icon' => ''];
    }

    /*
     * Add quick links input field
     */
    public function addQuickLink()
    {
        $this->quick_links[] = ['name' => '', 'url' => ''];
    }

    /*
     * This function is used to update the social media link.
     */
    public function removeSocialLink($index)
    {
        unset($this->social_links[$index]);
    }

    /*
     * Remove quick link field
     */
    public function removeQuickLink($index)
    {
        unset($this->quick_links[$index]);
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

    /*
     * This will update the order of quick links
     */
    public function updateQuickLinksOrder($newOrder)
    {
        $reorderedLinks = [];

        foreach ($newOrder as $index) {
            $reorderedLinks[] = $this->quick_links[$index];
        }

        $this->quick_links = $reorderedLinks;

        $generalSetting = GeneralSetting::firstOrNew(['category' => 'footer_setting']);
        $payload = $generalSetting->payload ?? [];
        $payload['quick_links'] = $this->quick_links;
        $generalSetting->payload = $payload;
        $generalSetting->save();
    }

    /*
     * This function is used to remove custom icon
     */
    public function removeCustomIcon($index)
    {
        if (isset($this->social_links[$index]['custom'])) {
            // If the file is stored, delete it from storage
            // if (is_string($this->social_links[$index]['custom'])) {
            //     \Storage::disk('public')->delete($this->social_links[$index]['custom']);
            // }

            // Remove the custom icon from the array
            unset($this->social_links[$index]['custom']);
        }
    }

    /**
     * This function is used to store the footer settings.
     */
    public function store($template_content)
    {
        $this->validate([
            'contact_phone' => 'required|string',
            'contact_location' => 'required|string',
            'contact_email' => 'required|string',
            'contact_website' => 'required|string',
            'credits_webpage' => 'required|string',
        ]);


        // Process and store custom icons
        foreach ($this->social_links as $index => $link) {
            if (isset($link['custom']) && $link['custom']) {

                $fileName = $link['custom']->getClientOriginalName();
                $filePath = 'footer_custom_icons/' . $fileName;

                $storedPath = StorageService::storeToMultipleDisk($filePath, $link['custom']->get());

                $this->social_links[$index]['custom'] = $storedPath;
            }
        }


        $generalSetting = GeneralSetting::firstOrNew(['category' => 'footer_setting']);
        $payload = $generalSetting->payload ?? [];

        $payload['contact_phone'] = $this->contact_phone;
        $payload['contact_location'] = $this->contact_location;
        $payload['contact_email'] = $this->contact_email;
        $payload['contact_website'] = $this->contact_website;
        $payload['credits_webpage'] = $this->credits_webpage;
        $payload['social_links'] = $this->social_links;
        $payload['quick_links'] = $this->quick_links;
        $payload['footer_markdown'] = $template_content;

        $generalSetting->payload = $payload;
        $generalSetting->footer_custom_css = $this->footer_custom_css;
        $generalSetting->footer_custom_js = $this->footer_custom_js;
        $generalSetting->footer_custom_html = $this->footer_custom_html;

        $generalSetting->save();

        return redirect()->route('footer-setting')->with('success', 'Settings updated successfully.');
    }

    /*
     * This function is used to reset the form.
     */
    public function render()
    {
        return view('generalsetting::livewire.footer_setting', [
            'pageType' => 'withHeader',
        ]);
    }
}
