<?php

namespace Modules\RolePermissions\Livewire\Permissions;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\RolePermissions\Models\Permission;

class ListPermission extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'module', 'title' => 'Module'],
        // ['field' => 'description', 'title' => 'Description'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '10%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '10%'],
    ];

    public function render()
    {
        $data = Permission::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('module', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('rolepermissions::livewire.permission.index', ['data' => $data]);
    }

    public function destroy($id)
    {
        $role = Permission::find($id);

        if ($role->is_default) {

            session()->flash('error', 'Unable to delete a default role!');
        } else {
            
            $role->delete();
            session()->flash('success', 'Data deleted successfully.');            
        }
    }
}
