<?php

namespace Modules\Admin\Livewire\Employees;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Admin\Models\Employee;

class ListEmployee extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'email', 'title' => 'Email'],
        ['field' => 'mobile_number', 'title' => 'Mobile #'],
        ['field' => 'role_name', 'title' => 'Role'],
        ['field' => 'country_name', 'title' => 'Country'],
        ['field' => 'created_at', 'title' => 'Date Created', 'type' => 'datetime', 'width' => '10%'],
        ['field' => 'updated_at', 'title' => 'Date Updated', 'type' => 'datetime', 'width' => '10%'],
    ];

    public function render()
    {
        $data = Employee::query()
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'Super Admin');
            })
            ->where(function ($query) {
                $query->where('employee_id', 'like', '%'.$this->search.'%')
                    ->orWhere('first_name', 'like', '%'.$this->search.'%')
                    ->orWhere('last_name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%')
                    ->orWhere('mobile_number', 'like', '%'.$this->search.'%')
                    ->orWhereHas('country', function ($query) {
                        $query->where('name', 'like', '%'.$this->search.'%');
                    });
            })
            ->paginate(10);
            
        return view('admin::livewire.employee.list-employee', ['data' => $data]);
    }

    public function destroy($id)
    {
        $employee = Employee::notDefault()->find($id);

        $employee->syncRoles([]);
        $employee->delete();

        session()->flash('success', 'Data deleted successfully.');
    }
}
