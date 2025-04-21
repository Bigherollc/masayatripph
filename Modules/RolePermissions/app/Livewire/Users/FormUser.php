<?php

namespace Modules\RolePermissions\Livewire\Users;

use Livewire\Attributes\Rule;
use Livewire\Component;
use App\Models\User;
use Modules\RolePermissions\Models\Role;

class FormUser extends Component
{
    #[Rule('required|max:255')]
    public $user_id;

    public $action = '';

    #[Rule('required|max:255')]
    public $selectedRole = [];

    public $roles = [];

    public $users = [];

    public $user;

    public function createUserRole()
    {
        $this->validate();

        $user = User::findOrFail($this->user_id);
        $user->syncRoles($this->selectedRole);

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
            $this->user_id = $id;
            $this->user = User::findOrFail($id);
            $this->selectedRole = $this->user->getRoleNames()->toArray();
        } else {
            $this->users = User::whereDoesntHave('roles')->get();
        }
        $this->roles = Role::all()->pluck('name');
    }

    public function render()
    {
        return view('rolepermissions::livewire.user.form-user');
    }
}
