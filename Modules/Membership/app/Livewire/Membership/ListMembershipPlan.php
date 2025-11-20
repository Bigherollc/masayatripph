<?php

namespace Modules\Membership\Livewire\Membership;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Membership\Models\MembershipPlan;
use Illuminate\Support\Facades\Http;

class ListMembershipPlan extends Component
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
        // ['field' => 'discount_rate', 'title' => 'Discount Rate'],
        ['field' => 'annual_spending_amount_display', 'title' => 'Annual Spend Amount'],
        // ['field' => 'points_multiplier', 'title' => 'Points Multiplier'],
        ['field' => 'privileges', 'title' => 'Privileges','type'=>'array','array_key' => 'name','array_icon' => 'icon','width' => '40%'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '10%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '10%'],
    ];

    public function render()
    {
        $data = MembershipPlan::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%');
                $query->orWhere('description', 'like', '%'.$this->search.'%');
            })
            ->paginate($this->perPage);

        return view('membership::livewire.membership-plan.list-membership-plan', ['data' => $data]);
    }

    public function destroy($id)
    {
        // $response = Http::delete(route('admin.membership.plans.destroy', $id));
    
        // if ($response->successful()) {
        //     session()->flash('success', 'Plan deleted successfully');
        // } else {
        //     session()->flash('error', 'Failed to delete plan');
        // }
        if (auth()->guard('admin')->user()->hasPermissionTo('membership plans delete')) {
            MembershipPlan::find($id)->delete();
            session()->flash('success', 'Data deleted successfully.');
        } else {
            session()->flash('error', 'You have no permission to delete this membership!');
        }
    }
}
