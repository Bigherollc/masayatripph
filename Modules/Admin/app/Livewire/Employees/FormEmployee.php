<?php

namespace Modules\Admin\Livewire\Employees;

use App\Models\Country;
// use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Admin\Models\Employee;
use Modules\RolePermissions\Models\Role;
use Illuminate\Validation\Rule;

class FormEmployee extends Component
{
    public $id;

    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $mobile_number;
    public $employee_id;
    public $country_id;
    public $selectedRole;

    public $roles = [];
    public $countries = [];
    public $employee;

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->id,
            'mobile_number' => 'nullable|string|max:255',
            'employee_id' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'selectedRole' => 'required|string|max:255',
            'password' => [
                Rule::when(!$this->id, 'required'), // required when creating
                Rule::when($this->id, 'nullable'), // nullable when updating
                'min:8'
            ],
        ];
    }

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
            $this->employee = Employee::findOrFail($this->id);
            $this->employee->update($employeeData);
            $this->employee->syncRoles($this->selectedRole);
        } else {
            $employeeData = array_merge(
                $employeeData, 
                [
                    'password' => bcrypt($this->password)
                ]
            );
            $this->employee = Employee::create($employeeData);
            $this->employee->syncRoles($this->selectedRole);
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
            $this->employee = Employee::findOrFail($id);
            $this->first_name = $this->employee->first_name;
            $this->last_name = $this->employee->last_name;
            $this->email = $this->employee->email;
            $this->employee_id = $this->employee->employee_id;
            $this->mobile_number = $this->employee->mobile_number;
            $this->country_id = $this->employee->country_id;
            $this->selectedRole = $this->employee->getRoleNames()->first();
        }

        // Exclude Super Admin role
        $this->roles = Role::where('name', '!=', 'Super Admin')->pluck('name');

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
