<?php

namespace Modules\RolePermissions\Livewire\Roles;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\RolePermissions\Models\Role;

class ListRole extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        // ['field' => 'guard_name', 'title' => 'Guard Name'],
        // ['field' => 'description', 'title' => 'Description'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '10%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '10%'],
    ];

    public function render()
    {
        $data = Role::query()
            ->where(function ($query) {
                if (!auth()->user()->hasRole('Super Admin')) {
                    $query->where('name', '!=', 'Super Admin');
                }
            })
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('rolepermissions::livewire.role.list-role', ['data' => $data]);
    }

    public function destroy($id)
    {
        if (auth()->guard('admin')->user()->hasPermissionTo('roles delete')) {

            $role = Role::find($id);

            $role->delete();
            session()->flash('success', 'Data deleted successfully.');
        } else {
            session()->flash('error', 'You have no permission to delete this role');
        }
    }
}
