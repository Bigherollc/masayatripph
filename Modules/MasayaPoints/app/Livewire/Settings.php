<?php

namespace Modules\MasayaPoints\Livewire;

use App\Models\User;
use Livewire\Component;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;
use App\Traits\Actions;

class Settings extends Component
{
    use Actions;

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

    public $users = null;
    public $masaya = [
        'points' => 0,
        'user_id' => 0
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

        $this->users = User::select('id', 'firstName', 'lastName', 'membership_number')
            ->where('status', 1)
            ->where('userTypeId', 3)
            ->orderBy('firstName')
            ->get();
    }

    public function addMasayaPoints()
    {
        // Validation before assigning values
        $this->validate([
            'masaya.points' => 'required|integer|min:1',
            'masaya.user_id' => 'required|integer|exists:users,id',
        ]);

        $points = $this->masaya['points'];
        $user_id = $this->masaya['user_id'];


        try {
            $masaya_points = MasayaPoints::firstOrCreate(
                ['user_id' => $user_id],
                ['total_points' => 0, 'available_points' => 0]
            );

            $from_points = $masaya_points->available_points;
            $to_points = $from_points + $points;

            MasayaPointsTransaction::create([
                'user_id' => $user_id,
                'from' => $from_points,
                'to' => $to_points,
                'description' => 'Manual points added by user-id: ' . auth()->id() . ' from ' . $from_points . ' to ' . $to_points,
            ]);

            $masaya_points->increment('total_points', $points);
            $masaya_points->increment('available_points', $points);
            $user = $this->users->where('id', $user_id)->first();

            $this->saveAction(auth()->id(), 'Masaya Points', 'Manually added ' . $points . ' points to user-id: ' . $user_id);

            session()->flash('success', 'Masaya Points Added to ' . $user->firstName . ' ' . $user->lastName . ' with id ' . $user->id . '!');
        } catch (\Exception $e) {
            session()->flash('error', 'Error adding Masaya Points to user-id: ' . $user_id . '!');
            return;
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
