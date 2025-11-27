<?php

namespace Modules\Membership\Livewire\MembershipSetting;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Membership\Models\MembershipPlan;

class ListMembershipSetting extends Component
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
        ['field' => 'description', 'title' => 'Description'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '20%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '20%'],
    ];

    public function render()
    {
        $data = MembershipPlan::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
                $query->orWhere('description', 'like', '%'.$this->search.'%');
            })
            ->paginate($this->perPage);

        return view('membership::livewire.membership-setting.list-membership-setting', ['data' => $data]);
    }

    public function destroy($id)
    {
        MembershipPlan::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
