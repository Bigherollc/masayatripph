<?php

namespace Modules\Admin\Livewire\Employees;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\Admin\Models\Employee;

class ListEmployee extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    
    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $search = '';
    public $perPage = 10;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'name', 'title' => 'Name'],
        ['field' => 'email', 'title' => 'Email'],
        ['field' => 'mobile_number', 'title' => 'Mobile #'],
        ['field' => 'role_name', 'title' => 'Role'],
        ['field' => 'country_name', 'title' => 'Country'],
        ['field' => 'created_at', 'title' => 'Date Created'],
        ['field' => 'updated_at', 'title' => 'Date Updated'],
    ];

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

    public function render()
    {
        $data = Employee::query()
            ->whereDoesntHave('roles', fn($q) => $q->where('name', 'Super Admin'))
            ->where(function ($query) {
                $query->where('employee_id', 'like', '%' . $this->search . '%')
                      ->orWhere('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('mobile_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('country', fn($q) =>
                          $q->where('name', 'like', '%' . $this->search . '%')
                      );
            })
            ->paginate((int) $this->perPage); // Ensure it's treated as integer

        return view('admin::livewire.employee.list-employee', compact('data'));
    }

    public function destroy($id)
    {
        $employee = Employee::notDefault()->find($id);

        if ($employee) {
            $employee->syncRoles([]);
            $employee->delete();
            session()->flash('success', 'Data deleted successfully.');
        }
    }
}
