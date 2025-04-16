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
        ['field' => 'guard_name', 'title' => 'Guard Name'],
        ['field' => 'description', 'title' => 'Description'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '10%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '10%'],
    ];

    public function render()
    {
        $data = Role::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%')
                    ->orWhere('guard_name', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('rolepermissions::livewire.role.list-role', ['data' => $data]);
    }

    public function destroy($id)
    {
        $role = Role::find($id);

        if ($role->is_default) {

            session()->flash('error', 'Unable to delete a default role!');
            return;
        }

        $role->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
