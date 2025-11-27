<?php

namespace Modules\Membership\Livewire\MembershipProfile;


use App\Models\Country;
use App\Models\User;
use Modules\Membership\Models\MembershipPlan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;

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
        $user = User::find(Auth::id());

        $user->update([
            'firstName' => $this->firstName,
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

        session()->flash('success', 'Profile successfully updated.');
    }

    public function updateMembership()
    {
        $memberPlan = MembershipPlan::where('slug', 'member')->first();

        $user = User::find(Auth::id());

        $user->update([
            'membership_number' => $this->generateUniqueMembershipNumber()
        ]);

        $user->customer()->create([
            'birthday' => $this->birthday
        ]);

        if($memberPlan) {
            $user->membershipPlan()->create([
                'user_id' => $user->id,
                'plan_id' => $memberPlan->id
            ]);
        }

        return redirect()->route('membership.my-account');
    }

    public function render()
    {
        $countries = Country::orderBy('name')->get();
        $countries = $countries->map(function ($item) {
            return ['value' => $item['name'], 'title' => $item['name']];
        });

        return view('membership::livewire.membership-profile.form-membership-profile', compact('countries'));
    }

    private function generateUniqueMembershipNumber()
    {
        do {
            $number = random_int(1000000000, 9999999999);
        } while (User::where('membership_number', $number)->exists());

        return $number;
    }

}
