<?php

namespace Modules\RolePermissions\Livewire\Users;

use Livewire\Attributes\Rule;
use Livewire\Component;
use App\Models\User;
use Modules\RolePermissions\Models\Role;

class FormUser extends Component
{
    public $id;

    #[Rule('required|max:255')]
    public $firstName;

    #[Rule('required|max:255')]
    public $lastName;

    #[Rule('required|email|unique:users|max:255')]
    public $email;

    #[Rule('required|max:255')]
    public $password;

    #[Rule('nullable|max:255')]
    public $mobileNumber;

    #[Rule('required|max:255')]
    public $selectedRole;

    public $roles = [];

    public function createUserRole()
    {
        // $this->validate();

        $userData = [
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'mobileNumber' => ltrim($this->mobileNumber, '0')
        ];

        if ($this->id) {
            $user = User::findOrFail($this->id);
            $user->update($userData);
            $user->syncRoles($this->selectedRole);
        } else {
            $userData = array_merge(
                $userData, 
                [
                    'password' => bcrypt($this->password),
                    'userTypeId' => 1
                ]
            );
            $user = User::create($userData);
            $user->syncRoles($this->selectedRole);
        }

        session()->flash('success', 'Role assign to user successfully.');

        $this->reset();
    }

    public function create()
    {
        $this->createUserRole();

        return redirect()->to('/admin/role-permissions/users');
    }

    public function createAnother()
    {
        $this->createUserRole();
    }

    public function cancel()
    {
        $this->reset();
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->id = $id;
            $this->user = User::findOrFail($id);
            $this->firsName = $this->user->firstName;
            $this->lastName = $this->user->lastName;
            $this->email = $this->user->email;
            $this->mobileNumber = $this->user->mobileNumber;
            $this->selectedRole = $this->user->getRoleNames()->first();
        }

        $this->roles = Role::all()->pluck('name');
    }

    public function render()
    {
        return view('rolepermissions::livewire.user.form-user');
    }
}
