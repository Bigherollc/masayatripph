<?php

namespace Modules\RestaurantManagers\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\RolePermissions\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::updateOrCreate(
            [
                'name' => 'restaurant manager create',
                'module' => 'restaurant manager'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant manager edit',
                'module' => 'restaurant manager'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant manager list',
                'module' => 'restaurant manager'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant manager delete',
                'module' => 'restaurant manager'
            ],
            [
                'guard_name' => 'admin'
            ]
        );
    }
}
