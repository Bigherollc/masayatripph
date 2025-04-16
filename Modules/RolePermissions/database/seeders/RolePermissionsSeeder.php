<?php

namespace Modules\RolePermissions\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\RolePermissions\Models\Role;

class RolePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    	//Roles
    	$superAdmin = Role::create([
    		'name' => 'Super Admin',
    		'guard_name' => 'web',
            'description' => 'Full access to all system functions and configurations.',
            'is_default' => 1
    	]);

    	$admin = Role::create([
    		'name' => 'Admin',
    		'guard_name' => 'web',
    		'description' => 'High-level access to manage core content and features.',
	        'is_default' => 1
    	]);

    	$staff = Role::create([
    		'name' => 'Staff',
    		'guard_name' => 'web',
            'description' => 'Limited access to manage content loading.',
            'is_default' => 1
    	]);

    	$contributor  = Role::create([
    		'name' => 'Contributor',
    		'guard_name' => 'web',
            'description' => 'Minimal access for external collaborators or part-time staff.',
            'is_default' => 1
    	]);

    	$moderator  = Role::create([
    		'name' => 'Moderator',
    		'guard_name' => 'web',
            'description' => 'Focused on community engagement and moderation tasks.',
            'is_default' => 1
    	]);
    }
}
