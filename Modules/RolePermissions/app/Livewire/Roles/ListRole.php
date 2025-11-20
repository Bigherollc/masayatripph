<?php

namespace Modules\RolePermissions\Livewire\Roles;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\RolePermissions\Models\Role;

class ListRole extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $search = '';
    public $perPage = 10;

    // When search input updates, reset to page 1
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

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
            ->paginate($this->perPage);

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
