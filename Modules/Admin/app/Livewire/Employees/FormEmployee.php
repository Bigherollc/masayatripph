<?php

namespace Modules\Admin\Livewire\Employees;

use App\Models\Country;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Admin\Models\Employee;
use Modules\RolePermissions\Models\Role;

class FormEmployee extends Component
{
    public $id;

    #[Rule('required|max:255')]
    public $first_name;

    #[Rule('required|max:255')]
    public $last_name;

    #[Rule('required|email|unique:users|max:255')]
    public $email;

    #[Rule('required|max:255')]
    public $password;

    #[Rule('nullable|max:255')]
    public $mobile_number;

    #[Rule('nullable|max:255')]
    public $employee_id;

    #[Rule('nullable|max:255')]
    public $country_id;

    #[Rule('required|max:255')]
    public $selectedRole;

    public $roles = [];
    public $countries = [];

    public function createEmployee()
    {
        $this->validate();

        $employeeData = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'mobile_number' => ltrim($this->mobile_number, '0'),
            'employee_id' => $this->employee_id,
            'country_id' => $this->country_id
        ];

        if ($this->id) {
            $employee = Employee::findOrFail($this->id);
            $employee->update($employeeData);
            $employee->syncRoles($this->selectedRole);
        } else {
            $employeeData = array_merge(
                $employeeData, 
                [
                    'password' => bcrypt($this->password)
                ]
            );
            $employee = Employee::create($employeeData);
            $employee->syncRoles($this->selectedRole);
        }

        session()->flash('success', 'Role assign to employee successfully.');

        $this->reset();
    }

    public function create()
    {
        $this->createEmployee();

        return redirect()->to('/admin/employees');
    }

    public function createAnother()
    {
        $this->createEmployee();
    }

    public function cancel()
    {
        $this->reset();
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->id = $id;
            $this->employee = User::findOrFail($id);
            $this->first_name = $this->employee->first_name;
            $this->last_name = $this->employee->last_name;
            $this->email = $this->employee->email;
            $this->mobile_number = $this->employee->mobile_number;
            $this->country_id = $this->employee->country_id;
            $this->selectedRole = $this->employee->getRoleNames()->first();
        }

        $this->roles = Role::all()->pluck('name');

        $this->countries = Country::select(['name','id'])->get();
        $this->countries = $this->countries->map(function ($country) {
            return [
                'value' => $country->id,
                'title' => $country->name,
            ];
        });
    }

    public function render()
    {
        return view('admin::livewire.employee.form-employee');
    }
}
