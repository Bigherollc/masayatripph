<?php

namespace Modules\UserChangePassword\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;


class UserChangePassword extends Component
{
    public $current_password, $new_password, $new_password_confirmation;
    public $user;
    public function mount()
    {
        $encryptedId = request()->query('id');
        $id = Crypt::decryptString($encryptedId);
        $this->user = User::find($id);
    }

    public function changePassword()
    {
        $this->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'confirmed'],
        ]);

        if (!Hash::check($this->current_password, $this->user->password)) {
            session()->flash('error', "The current password is incorrect.");
        } else {
            $this->user->password = Hash::make($this->new_password);
            $this->user->save();
            session()->flash('success', "You successfully change password.");
            Auth::logout();
            return redirect('/adminLogin')->with('success', "Password changed successfully. Please log in again.");
        }
    }

    public function render()
    {
        return view("userchangepassword::livewire.change_password", [
            'pageType' => 'withHeader',
        ]);
    }
}
