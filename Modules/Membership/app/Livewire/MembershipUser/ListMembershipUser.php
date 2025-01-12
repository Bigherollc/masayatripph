<?php

namespace Modules\Membership\Livewire\MembershipUser;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Membership\Models\MembershipUser;

class ListMembershipUser extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'user.id', 'title' => 'ID'],
        ['field' => 'user.firstName', 'title' => 'First Name'],
        ['field' => 'user.lastName', 'title' => 'Last Name'],
        ['field' => 'user.email', 'title' => 'Email'],
        ['field' => 'plan.name', 'title' => 'Plan'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '20%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '20%'],
    ];

    public function render()
    {
        $data = MembershipUser::query()
            ->with(['user','plan'])
//            ->where(function ($query) {
//                $query->where('name', 'like', '%' . $this->search . '%');
//                $query->orWhere('description', 'like', '%' . $this->search . '%');
//            })
            ->paginate(10);

        return view('membership::livewire.membership-user.list-membership-user', ['data' => $data]);
    }

    public function destroy($id)
    {
        MembershipUser::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
