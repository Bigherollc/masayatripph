<?php


namespace Modules\Membership\Livewire\MembershipUser;

use Livewire\WithPagination;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;
use Modules\Membership\Models\MembershipUser;


class ListMembershipUser extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'description', 'title' => 'Description'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '20%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '20%'],
    ];

    public function render()
    {
        $data = MembershipUser::query()
//            ->where(function ($query) {
//                $query->where('name', 'like', '%' . $this->search . '%');
//                $query->orWhere('description', 'like', '%' . $this->search . '%');
//            })
            ->paginate(10);
        return view('membership::livewire.membership-user.list-membership-user', ['data' => $data]);
    }

    public function destroy($id){
        MembershipUser::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }

}
