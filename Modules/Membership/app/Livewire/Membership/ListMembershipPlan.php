<?php

namespace Modules\Membership\Livewire\Membership;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Membership\Models\MembershipPlan;

class ListMembershipPlan extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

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
            ->paginate(10);

        return view('membership::livewire.membership-plan.list-membership-plan', ['data' => $data]);
    }

    public function destroy($id)
    {
        MembershipPlan::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
