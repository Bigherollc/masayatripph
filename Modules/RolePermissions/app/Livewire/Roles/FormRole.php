<?php

namespace Modules\RolePermissions\Livewire\Roles;

use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\RolePermissions\Models\Role;
use Modules\RolePermissions\Models\Permission;

class FormRole extends Component
{
    public $id;

    #[Rule('required|max:255')]
    public $name = '';

    #[Rule('nullable|max:1000')]
    public $description = '';

    #[Rule('nullable|max:1000')]
    public $guard_name = '';

    #[Rule('nullable')]
    public $permissions = [];

    #[Rule('nullable')]
    public $selectedPermissions = [];

    #[Rule('boolean')]
    public $is_default = 0;

    public function createRole()
    {
        dd($this->selectedPermissions);
        $this->validate();

        if ($this->id) {
            $role = Role::findOrFail($this->id);
            $role->update([
                'name' => $this->name,
                'description' => $this->description,
                'guard_name' => $this->guard_name,
                'is_default' => $this->is_default
            ]);
            // $role->privileges()->sync($this->privileges);
            // session()->flash('success', 'Role updated successfully.');
        } else {
            $plan = Role::create([
                'name' => $this->name,
                'description' => $this->description,
                'guard_name' => $this->guard_name,
                'is_default' => $this->is_default
            ]);
            // $plan->privileges()->sync($this->privileges);
            // session()->flash('success', 'Membership plan created successfully.');
        }

        $this->reset();
    }

    public function create()
    {
        $this->createRole();

        return redirect()->to('/role-permissions/roles');
    }

    public function createAnother()
    {
        $this->createRole();
    }

    public function cancel()
    {
        $this->reset();
    }

    public function toggle()
    {
        $this->is_default = $this->is_default ? 0 : 1;
    }

    public function togglePermission($permissionId)
    {
        if ($permissionId == '*') {
            $this->selectedPermissions = $this->permissions;
        } else {
            if (in_array($permissionId, $this->selectedPermissions)) {
                $this->selectedPermissions = array_diff($this->selectedPermissions, [$permissionId]);
            } else {
                $this->selectedPermissions[] = $permissionId;
            }
        }

        dd($this->selectedPermissions);

    }

    public function mount($id = null)
    {
        if ($id) {
            $role = Role::findOrFail($id);
            $this->id = $role->id;
            $this->name = $role->name;
            $this->description = $role->description;
            $this->guard_name = $role->guard_name;
            $this->is_default = $role->is_default;
            $this->permissions = $role->permissions()->pluck('role_id')->toArray();
        }
    }

    public function render()
    {
        $modules = Permission::select('module')->distinct()->get();
        $permission_list = Permission::select(['id', 'name', 'module'])->get();
        $this->permissions = $permission_list->pluck('id')->toArray();
        $result = [];

        if($modules) {
            foreach ($modules as $value) {
                $filtered = $permission_list->filter(function ($permission) use ($value) {
                    return $value->module == $permission->module;
                });

                $result[] = [
                    'module' => $value->module,
                    'permissions' => $filtered
                ];
            }
        }

        return view('rolepermissions::livewire.role.form-role', ['permission_list' => $result]);
    }
}
