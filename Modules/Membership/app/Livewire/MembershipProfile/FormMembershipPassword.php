<?php

namespace Modules\Membership\Livewire\MembershipProfile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

    #[Rule('required|same:password|max:255')]
    public $password_confirmation = '';

    public function updatePassword()
    {

        $this->validate([
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($this->old_password, $user->password)) {
            $this->addError('old_password', 'The old password is incorrect.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->password),
        ]);

        $this->reset(['old_password', 'password', 'password_confirmation']);


        session()->flash('success', 'Your password has been updated successfully.');
    }


    public function render()
    {
        return view('membership::livewire.membership-profile.form-membership-password');
    }
}
