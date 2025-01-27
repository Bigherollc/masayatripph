<?php

namespace Modules\Membership\Livewire\MembershipProfile;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;

class FormMembershipProfile extends Component
{
    public $id;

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
    public $birthdate = '';




    public function create()
    {
        $this->createMembershipPlan();

    }

    public function mount($id = null)
    {
        if (Auth::check()) {
            $this->firstName = auth()->user()->firstName;
            $this->lastName = auth()->user()->lastName;
            $this->email = auth()->user()->email;
            $this->mobileNumber = auth()->user()->mobileNumber;
        }
    }

    public function render()
    {
        return view('membership::livewire.membership-profile.form-membership-profile');
    }
}
