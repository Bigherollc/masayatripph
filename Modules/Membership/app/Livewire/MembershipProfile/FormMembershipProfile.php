<?php

namespace Modules\Membership\Livewire\MembershipProfile;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;
use function Symfony\Component\Translation\t;

class FormMembershipProfile extends Component
{
    public $id;

    #[Rule('required|max:255')]
    public $firstName = 'dddd';

    #[Rule('required|max:255')]
    public $lastName = 'asa';

    #[Rule('required|max:255')]
    public $city = 'sas';

    #[Rule('required|max:255')]
    public $country = 'sa';

    #[Rule('required|max:255')]
    public $passport = 'dd';

    #[Rule('required|max:255')]
    public $email = 'dsd';

    #[Rule('required|max:255')]
    public $mobileNumber = 'sds';

    #[Rule('required|max:255')]
    public $birthdate = 'sdsd';




    public function create()
    {
        $this->createMembershipPlan();

    }

    public function mount($id = null)
    {
        $this->firstName = "Jayvee";
        if (Auth::check()) {
//            $this->firstName = auth()->firstName;
//            $this->lastName = auth()->lastName;
//            $this->email = auth()->email;
//            $this->mobileNumber = auth()->mobileNumber;
        }
    }

    public function render()
    {
        $this->firstName = "Jayvee";
        return view('membership::livewire.membership-profile.form-membership-profile');
    }
}
