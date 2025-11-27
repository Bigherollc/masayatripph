<?php

namespace Modules\RolePermissions\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class ListUser extends Component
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
        ['field' => 'email', 'title' => 'Email'],
        ['field' => 'mobileNumber', 'title' => 'Mobile #'],
        ['field' => 'role_names', 'title' => 'Role'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '10%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '10%'],
    ];

    public function render()
    {
        $data = User::query()
            ->where(function ($query) {
                $query->where('firstName', 'like', '%'.$this->search.'%')
                ->where('lastName', 'like', '%'.$this->search.'%')
                ->where('email', 'like', '%'.$this->search.'%')
                ->where('mobileNumber', 'like', '%'.$this->search.'%');
            })
            // ->whereHas('roles')
            ->paginate($this->perPage);

        return view('rolepermissions::livewire.user.list-user', ['data' => $data]);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        $user->syncRoles([]);
        session()->flash('success', 'Data deleted successfully.');
    }
}
