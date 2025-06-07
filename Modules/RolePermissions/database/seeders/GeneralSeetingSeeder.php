<?php

namespace Modules\RolePermissions\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\RolePermissions\Models\Permission;

class GeneralSeetingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // General Setting CRUD
        Permission::updateOrCreate(
            [
                'name' => 'general setting create',
                'module' => 'generalsetting'
            ],
            [
                'guard_name' => 'admin'
            ]
        );
        
        Permission::updateOrCreate(
            [
                'name' => 'general setting read',
                'module' => 'generalsetting'
            ],
            [
                'guard_name' => 'admin'
            ]
        );
        
        Permission::updateOrCreate(
            [
                'name' => 'general setting update',
                'module' => 'generalsetting'
            ],
            [
                'guard_name' => 'admin'
            ]
        );
        
        Permission::updateOrCreate(
            [
                'name' => 'general setting delete',
                'module' => 'generalsetting'
            ],
            [
                'guard_name' => 'admin'
            ]
        );
        // End of General Setting CRUD
    }
}
