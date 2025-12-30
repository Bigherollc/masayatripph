<?php

namespace Modules\Admin\Livewire\Employees;

use App\Models\Country;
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
    public $selectedRole;

    public $roles = [];
    public $countries = [];
    public $employee;

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')
                    ->ignore($this->id)
                    ->whereNull('deleted_at'),
            ],
            'mobile_number' => 'nullable|string|max:255',
            'selectedRole' => 'required|string|max:255',
            'password' => [
                Rule::when(!$this->id, 'required'),
                Rule::when($this->id, 'nullable'),
                'min:8'
            ],
        ];
    }

    private function generateEmployeeId(): string
    {
        $last = Employee::orderByDesc('id')->first();
        $nextId = ($last?->id ?? 0) + 1;
        return 'EMP-' . str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);
    }

    public function createEmployee()
    {
        $this->validate();

        $employeeData = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'mobile_number' => ltrim($this->mobile_number, '0'),
            'employee_id' => $this->generateEmployeeId(),
            'country_id' => Country::first()?->id ?? 1,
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
        return redirect()->to(url()->previous());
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
            $this->mobile_number = $this->employee->mobile_number;
            $this->selectedRole = $this->employee->getRoleNames()->first();
        }

        $this->roles = Role::where('name', '!=', 'Super Admin')->pluck('name');
        $this->countries = [];
    }

    public function render()
    {
        return view('admin::livewire.employee.form-employee');
    }
}
