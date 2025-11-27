<?php

namespace Modules\Admin\Repositories;

use App\Models\ActionHistory;
use Modules\Admin\Models\Employee;
use Illuminate\Support\Facades\DB;

class EmployeeRepository extends Repository
{
    const STATUS_ACTIVATE = 1;
    const STATUS_DEACTIVATE = 0;
    /**
     * Create new instance of employee repository.
     *
     * @param employee contact Contact model
     */
    public function __construct(Employee $employee, ActionHistory $actionHistory)
    {
        parent::__construct($employee);
        $this->employee = $employee;
        $this->actionHistory = $actionHistory;
    }

    public function activate($request, $id)
    {
        $employee = $this->employee->notDefault()->find($id);

        if (! $employee) {
            session()->flash('success', 'Unable to proceed for the super admin role.');

            return;
        }

        DB::beginTransaction();
        try {
            $employee->status = self::STATUS_ACTIVATE;
            $employee->save();

            $this->actionHistory->create([
                'userId' => auth()->id(),
                'action' => 'Activate Employee',
                'description' => 'Activated '.$employee->firstName.' '.$employee->lastName.' in Employee',
            ]);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $employee;
    }

    public function deactivate($request, $id)
    {
        $employee = $this->employee->notDefault()->find($id);

        if (! $employee) {
            session()->flash('success', 'Unable to proceed for the super admin role.');

            return;
        }

        DB::beginTransaction();
        try {
            $employee->status = self::STATUS_DEACTIVATE;
            $employee->save();

            $this->actionHistory->create([
                'userId' => auth()->id(),
                'action' => 'Deactivate Employee',
                'description' => 'Deactivated '.$employee->firstName.' '.$employee->lastName.' in Employees',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $employee;
    }

    public function delete($id)
    {
        $employee = $this->employee->notDefault()->find($id);

        if (! $employee) {
            session()->flash('error', 'Unable to proceed for the super admin role or employee not found.');
            return;
        }

        DB::transaction(function () use ($employee) {
            $fullName = trim($employee->firstName . ' ' . $employee->lastName);

            // log BEFORE delete so you can still use the name
            $this->actionHistory->create([
                'userId'      => auth()->id(),
                'action'      => 'Delete Employee',
                'description' => "Deleted {$fullName} from Employees",
            ]);

            // soft delete (sets deleted_at)
            $employee->delete();
        });

        return $employee;
    }
}
