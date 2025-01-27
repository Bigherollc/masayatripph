<?php

namespace Modules\Membership\Livewire\MembershipProfile;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;
use function Symfony\Component\Translation\t;

class FormMembershipPassword extends Component
{

    #[Rule('required|max:255')]
    public $password = '';

    #[Rule('required|max:255')]
    public $old_password = '';

    #[Rule('required|max:255')]
    public $password_confirmation = '';




    public function create()
    {
        $this->createMembershipPlan();

    }

    public function mount($id = null)
    {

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
        return view('membership::livewire.membership-profile.form-membership-password');
    }
}
