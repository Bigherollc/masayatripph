<?php

namespace Modules\Admin\Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Modules\Admin\Models\Employee;
use Carbon\Carbon;
use Spatie\Permission\Models\Permission;

class EmployeesSeeder extends Seeder
{
    const PH_CODE = 'PH';
    
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $country = Country::where('code', self::PH_CODE)->first();

        // Force delete existing employee with this email first (including soft deleted)
        Employee::where('email', 'daniel@bighero.ai')->withTrashed()->forceDelete();

        $admin = Employee::create([
            'first_name' => 'Daniel',
            'last_name' => 'Ray',
            'employee_id' => '01',
            'mobile_number' => '09176571809',
            'email' => 'daniel@bighero.ai',
            'password' => bcrypt('Dprimel22@@33'),
            'country_id' => $country->id,
            'is_default' => 1,
            'created_at' => Carbon::now(),
        ]);

        $admin->assignRole('Super Admin');

        // Assign all permissions with guard_name = 'admin'
        $permissions = Permission::where('guard_name', 'admin')->get();
        $admin->givePermissionTo($permissions);
    }
}
