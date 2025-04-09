<?php

namespace Modules\Membership\Livewire\MembershipProfile;


use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Log;

class FormMembershipProfile extends Component
{

    #[Rule('required|max:255')]
    public $firstName = '';

    #[Rule('required|max:255')]
    public $lastName = '';

    #[Rule('required|max:255')]
    public $city = '';

    #[Rule('required|max:255')]
    public $country = '';

    #[Rule('required|max:255')]
    public $passport = '';

    #[Rule('required|max:255')]
    public $email = '';

    #[Rule('required|max:255')]
    public $mobileNumber = '';

    #[Rule('required|max:255')]
    public $birthday = '';
    
    public $otp = true;

    public function mount()
    {
        $user = auth()->user();
        $user->load('profile');
        if (Auth::check()) {
            $this->firstName = auth()->user()->firstName;
            $this->lastName = auth()->user()->lastName;
            $this->email = auth()->user()->email;
            $this->mobileNumber = auth()->user()->mobileNumber;
            $this->otp = auth()->user()->otp;
            $this->birthday = optional($user->profile)->birthday;
            $this->city = optional($user->profile)->city;
            $this->country = optional($user->profile)->country;
            $this->passport = optional($user->profile)->passport;
        }
    }

    public function submit()
    {
        $resultMessage = event(new MessageSent($this->firstName));
        Log::info($resultMessage);
        if (is_array($resultMessage) && count($resultMessage) > 0) {
            session()->flash('success', $resultMessage[0]);
        } else {
            session()->flash('success', 'No messages found.');
        }
        
        $user = User::find(Auth::id());

        $user->update([
            // 'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'mobileNumber' => $this->mobileNumber,
            'otp' => $this->otp,
        ]);

        $profile = [
            'birthday' => $this->birthday,
            'city' => $this->city,
            'country' => $this->country,
            'passport' => $this->passport,
        ];

        if ($user->profile) {
            $user->profile()->update($profile);
        } else {
            $user->profile()->create($profile);
        }

        // session()->flash('success', 'Profile successfully updated.');
        // session()->flash('success', $getMessage);
    }

    public function render()
    {
        $countries = Country::orderBy('name')->get();
        $countries = $countries->map(function ($item) {
            return ['value' => $item['name'], 'title' => $item['name']];
        });

        return view('membership::livewire.membership-profile.form-membership-profile', compact('countries'));
    }

}
