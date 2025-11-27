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

    #[Rule('nullable')]
    public $permissions = [];

    #[Rule('nullable')]
    public $selectedPermissions = [];

    public $permissionList = [];

    public $hasAllPermission = false;


    public function createRole()
    {
        $this->validate();

        // if (in_array('*', $this->selectedPermissions)) {
        //     $this->selectedPermissions = $this->permissions;
        // }

        if ($this->id) {
            $role = Role::findOrFail($this->id);
            $role->update([
                'name' => $this->name,
                // 'description' => $this->description,
                // 'guard_name' => $this->guard_name,
                // 'is_default' => $this->is_default
            ]);

            $role->syncPermissions($this->selectedPermissions);
            session()->flash('success', 'Role updated successfully.');
        } else {
            $role = Role::create([
                'name' => $this->name,
                // 'description' => $this->description,
                // 'guard_name' => $this->guard_name,
                // 'is_default' => $this->is_default
            ]);
            $role->syncPermissions($this->selectedPermissions);
            session()->flash('success', 'Role created successfully.');
        }

        $this->reset();
    }

    public function create()
    {
        $this->createRole();

        return redirect()->to('/admin/role-permissions/roles');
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
        $this->hasAllPermission = $this->hasAllPermission ? false : true;

        if($this->hasAllPermission) {
            $this->selectedPermissions = $this->permissions;
        } else {
            $this->selectedPermissions = [];
        }
    }

    // public function togglePermission($permissionId)
    // {
    //     if ($permissionId == '*') {
    //         $this->selectedPermissions = $this->permissions;
    //     } else {
    //         if (in_array($permissionId, $this->selectedPermissions)) {
    //             $this->selectedPermissions = array_diff($this->selectedPermissions, [$permissionId]);
    //         } else {
    //             $this->selectedPermissions[] = $permissionId;
    //         }
    //     }
    // }

    public function mount($id = null)
    {
        // Get current admin user (adjust guard if needed)
        $admin = auth()->guard('admin')->user();
        $isSuperAdmin = $admin && $admin->hasRole('Super Admin');

        $this->permissionList = $this->getPermissionsWithModule($isSuperAdmin);

        if ($id) {
            $role = Role::findOrFail($id);
            $this->id = $role->id;
            $this->name = $role->name;
            $this->selectedPermissions = $role->permissions()->pluck('name')->toArray();

            if(count($this->selectedPermissions) === count($this->permissions)) {
                $this->hasAllPermission = true;
            } 
        }
    }

    public function getPermissionsWithModule($isSuperAdmin = false)
    {
        $modulesQuery = Permission::where('guard_name', '!=', 'web');
        $permissionsQuery = Permission::where('guard_name', '!=', 'web');

        // Exclude "users management" module if not super admin
        if (!$isSuperAdmin) {
            $modulesQuery->where('module', '!=', 'users management');
            $permissionsQuery->where('module', '!=', 'users management');
        }

        $modules = $modulesQuery->select('module')->distinct()->get();
        $permission_list = $permissionsQuery->select(['id', 'name', 'module'])->get();
        $this->permissions = $permission_list->pluck('name')->toArray();
        $result = [];

        if($modules) {
            foreach ($modules as $value) {
                $filteredPermissions = $permission_list->filter(function ($permission) use ($value) {
                    return $value->module == $permission->module;
                });

                $permissionNames = $filteredPermissions->pluck('name')->toArray();

                $result[] = [
                    'module' => $value->module,
                    'permissions' => $permissionNames
                ];
            }
        }

        return $result;
    }

    public function render()
    {
        return view('rolepermissions::livewire.role.form-role', ['permission_list' => $this->permissionList]);
    }
}
