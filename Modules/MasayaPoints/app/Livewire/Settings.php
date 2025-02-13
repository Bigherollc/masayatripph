<?php

namespace Modules\MasayaPoints\Livewire;

use Livewire\Component;
use Modules\MasayaPoints\Models\MasayaPointsSetting;

class Settings extends Component
{
    public $formData = [
        'points_value' => 0,
        'purchase_ratio' => 0,
        'signup_reward' => 0,
        'first_purchase_reward' => 0,
        'exclusive_member_reward' => 0,
        'birthday_reward' => 0,
        'referral_reward' => 0,
        'newsletter_reward' => 0,
        'review_reward' => 0,
        'sharing_reward' => 0,
        'engagement_reward' => 0
    ];


    
    public function mount()
    {

        $settings = MasayaPointsSetting::find(1);
        if ($settings) {
            $this->formData['points_value'] = $settings->points_value;
            $this->formData['purchase_ratio'] = $settings->purchase_ratio;
            $this->formData['signup_reward'] = $settings->signup_reward;
            $this->formData['first_purchase_reward'] = $settings->first_purchase_reward;
            $this->formData['exclusive_member_reward'] = $settings->exclusive_member_reward;
            $this->formData['birthday_reward'] = $settings->birthday_reward;
            $this->formData['referral_reward'] = $settings->referral_reward;
            $this->formData['review_reward'] = $settings->review_reward;
            $this->formData['sharing_reward'] = $settings->sharing_reward;
            $this->formData['engagement_reward'] = $settings->engagement_reward;
            $this->formData['newsletter_reward'] = $settings->newsletter_reward;
        }
    }

    // Submit the form
    public function submitForm()
    {
        MasayaPointsSetting::updateOrCreate(
            ['id' => 1],
            [
                'points_value' => $this->formData['points_value'],
                'purchase_ratio' => $this->formData['purchase_ratio'],
                'signup_reward' => $this->formData['signup_reward'],
                'first_purchase_reward' => $this->formData['first_purchase_reward'],
                'exclusive_member_reward' => $this->formData['exclusive_member_reward'],
                'birthday_reward' => $this->formData['birthday_reward'],
                'referral_reward' => $this->formData['referral_reward'],
                'review_reward' => $this->formData['review_reward'],
                'sharing_reward' => $this->formData['sharing_reward'],
                'engagement_reward' => $this->formData['engagement_reward'],
                'newsletter_reward' => $this->formData['newsletter_reward'],
            ]
        );

        session()->flash('success', 'Masaya Points Settings saved successfully!');
    }

    public function render()
    {
        return view('masayapoints::livewire.settings');
    }
}
