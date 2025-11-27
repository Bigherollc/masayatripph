<?php

namespace Modules\Membership\Livewire\MembershipPrivileges;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Membership\Models\MembershipPrivilege;

class ListMembershipPrivileges extends Component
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
        ['field' => 'icon', 'title' => 'Icon', 'type' => 'icon', 'width' => '5%'],
        ['field' => 'name', 'title' => 'Name'],
        //        ['field' => 'description', 'title' => 'Description'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '20%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '20%'],
    ];

    public function render()
    {
        $data = MembershipPrivilege::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
                $query->orWhere('description', 'like', '%'.$this->search.'%');
            })
            ->paginate($this->perPage);

        return view('membership::livewire.membership-privileges.list-membership-privileges', ['data' => $data]);
    }

    public function destroy($id)
    {
        if (auth()->guard('admin')->user()->hasPermissionTo('membership privileges plans delete')) {
            MembershipPrivilege::find($id)->delete();
            session()->flash('success', 'Data deleted successfully.');
        } else {
            session()->flash('error', 'You have no permission to delete this membership privileges!');
        }
    }
}
