<?php

namespace Modules\Admin\Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Modules\Admin\Models\Employee;
use Carbon\Carbon;

class EmployeesSeeder extends Seeder
{
    const PH_CODE = 'PH';
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $country = Country::where('code', self::PH_CODE)->first();

        $admin = Employee::create([
            'first_name' => 'One Over Zero',
            'last_name' => 'Admin',
            'employee_id' => '1234567890',
            'mobile_number' => '09123456789',
            'email' => 'admin@oneoverzero.com',
            'password' => bcrypt('admin4one'),
            'country_id' => $country->id,
            'is_default' => 1,
            'created_at' => Carbon::now(),
        ]);

        $admin->assignRole('Super Admin');
    }
}
