<?php

namespace Modules\Membership\Livewire\MembershipUser;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Membership\Models\MembershipUser;

class ListMembershipUser extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $perPage = 10;
    protected $queryString = [
        'perPage' => ['except' => 10],
    ];

    public $columns = [
        ['field' => 'membership_number', 'title' => 'Member ID', 'width' => '10%'],
        ['field' => 'firstName', 'title' => 'First Name', 'width' => '15%'],
        ['field' => 'lastName', 'title' => 'Last Name', 'width' => '15%'],
        ['field' => 'email', 'title' => 'Email', 'width' => '15%'],
        ['field' => 'phone', 'title' => 'Phone', 'width' => '15%'],
        ['field' => 'birthday', 'title' => 'Birthday', 'width' => '15%'],
        ['field' => 'plan', 'title' => 'Plan', 'width' => '15%'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '15%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '15%'],
    ];

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $data = MembershipUser::query()
            ->join('users', 'users.id', '=', 'membership_users.user_id')
            ->join('membership_plans', 'membership_plans.id', '=', 'membership_users.plan_id')
            ->leftJoin('customers', 'customers.userId', '=', 'users.id')
            ->where(function ($query) {
                $query->where('firstName', 'like', '%' . $this->search . '%');
                $query->orWhere('lastName', 'like', '%' . $this->search . '%');
                $query->orWhere('membership_plans.name', 'like', '%' . $this->search . '%');
            })
            ->select('users.id as id','membership_users.created_at','membership_users.updated_at', 'users.email' ,'users.firstName','users.membership_number', 'users.lastName','users.mobileNumber as phone' ,
            \DB::raw('COALESCE(DATE_FORMAT(customers.birthday, "%Y-%m-%d"), "N/A") as birthday'),
            'membership_plans.name as plan')
            ->paginate($this->perPage);

        return view('membership::livewire.membership-user.list-membership-user', ['data' => $data]);
    }

    public function destroy($id)
    {
        if (auth()->guard('admin')->user()->hasPermissionTo('membership users delete')) {

            DB::transaction(function () use ($id) {
                $membershipUser = MembershipUser::where('user_id', $id)->first();
                if ($membershipUser) {
                    $membershipUser->delete();
                }

                $user = User::find($id);
                if ($user) {
                    $user->delete();
                }

                $customer = Customer::where('userId', $id)->first();
                if ($customer) {
                    $customer->delete();
                }
            });

            session()->flash('success', 'Data deleted successfully.');
        } else {
            session()->flash('error', 'You have no permission to delete this membership user');
        }
    }
}
