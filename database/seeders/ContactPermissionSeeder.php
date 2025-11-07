<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'community list',
                'guard_name' => 'admin',
                'description' => null,
                'module' => 'community management',
            ],
            [
                'name' => 'contact list',
                'guard_name' => 'admin',
                'description' => null,
                'module' => 'contact management',
            ],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                [
                    'name' => $permission['name'],
                    'guard_name' => $permission['guard_name'],
                ],
                [
                    'description' => $permission['description'],
                    'module' => $permission['module']
                ]
            );
        }
    }
}
