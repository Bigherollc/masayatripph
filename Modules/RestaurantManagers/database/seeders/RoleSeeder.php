<?php

namespace Modules\RestaurantManagers\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\RolePermissions\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::updateOrCreate(
            [
                'name' => 'Restaurant Manager'
            ],
            [
                'guard_name' => 'partner',
                'description' => 'Role for managing restaurant operations and staff'
            ]
        );

        Role::updateOrCreate(
            [
                'name' => 'Restaurant Staff',
    	    ],
            [
                'guard_name' => 'partner',
                'description' => 'Role for restaurant staff who can scan vouchers and perform basic operations'
            ]
        );
    }
}
