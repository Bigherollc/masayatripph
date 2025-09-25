<?php

namespace Modules\RolePermissions\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\RolePermissions\Models\Role;
use Modules\RolePermissions\Models\Permission;

class RolePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    	//Roles
    	Role::updateOrCreate(
            [
    		  'name' => 'Super Admin'
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

    	Role::updateOrCreate(
            [
                'name' => 'Admin'
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

    	Role::updateOrCreate(
            [
                'name' => 'Staff',
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

    	Role::updateOrCreate(
            [
                'name' => 'Contributor'
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

    	Role::updateOrCreate(
            [
                'name' => 'Moderator'
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Permissions
        //Dashboard
        Permission::updateOrCreate(
            [
                'name' => 'hotels report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotels generate report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tour packages report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Hotel Management
        Permission::updateOrCreate(
            [
                'name' => 'hotel management list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel management create',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel management update',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel management update status',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel management delete',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel user list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel user create',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel user update',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel user approval',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel booking list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Tours
        Permission::updateOrCreate(
            [
                'name' => 'tours list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tours create',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tours update',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tours delete',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'voucher sales list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'voucher sales manage status',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tour voucher user reviews list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tour voucher user reviews create',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Dining
        Permission::updateOrCreate(
            [
                'name' => 'restaurant list',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant create',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant update',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant manage status',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant delete',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining voucher list',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining voucher create',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining voucher update',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining voucher manage status',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining voucher delete',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Restaurant Management
        Permission::updateOrCreate(
            [
                'name' => 'restaurant managers list',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant managers create',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant managers update',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant managers delete',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant managers view',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'user restaurant assign',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'user restaurant unassign',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'user restaurant list',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant manager roles update',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'restaurant manager status update',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Restaurant Manager Partner Dashboard
        Permission::updateOrCreate(
            [
                'name' => 'partner dashboard access',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'partner'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'partner restaurant view',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'partner'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'partner restaurant create',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'partner'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'partner restaurant update',
                'module' => 'restaurant management'
            ],
            [
                'guard_name' => 'partner'
            ]
        );

        //Transportation
        Permission::updateOrCreate(
            [
                'name' => 'transportation category list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation category create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation category update',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation category delete',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation voucher list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation voucher create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation voucher update',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation voucher manage status',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation voucher delete',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation voucher user reviews list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation voucher user reviews create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Visa
        Permission::updateOrCreate(
            [
                'name' => 'visa type list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa type create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa type update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa type delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'application type list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'application type create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'application type update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'application type delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'faq list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'faq create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'faq update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'faq delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa voucher list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa voucher create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa voucher update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa voucher manage status',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa voucher delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa voucher user reviews list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa voucher user reviews create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Coupon Management
        Permission::updateOrCreate(
            [
                'name' => 'coupons list',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupons create',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupons update',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupons delete',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupon categories list',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupon categories create',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupon categories update',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupon categories delete',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Transactions

        Permission::updateOrCreate(
            [
                'name' => 'hotel transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotel transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tour transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tour transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'dining transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transportation transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'visa transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Users
        Permission::updateOrCreate(
            [
                'name' => 'users list',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'users create',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'users update',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'users manage status',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'users reset',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'users delete',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );


        //Memberships
        Permission::updateOrCreate(
            [
                'name' => 'membership plans list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership plans create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership plans update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership plans delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership privileges list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership privileges create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership privileges update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership privileges delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership users list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership users create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership users update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership users delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership settings list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'membership settings update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Users Management
        Permission::updateOrCreate(
            [
                'name' => 'roles list',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'roles create',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'roles update',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'roles delete',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'user roles list',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'user roles create',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'user roles update',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'user roles delete',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Masaya Points
        Permission::updateOrCreate(
            [
                'name' => 'masaya points order list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points order create',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points order update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points order delete',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya transaction list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points prices list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points prices create',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points prices update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points prices delete',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points settings list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya points settings update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Email Templates
        Permission::updateOrCreate(
            [
                'name' => 'email templates list',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'email templates create',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'email templates update',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'email templates send test',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'email templates manage tags',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'bookings list',
                'module' => 'bookings'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        // Permission::updateOrCreate(
        //     [
        //         'name' => 'coupons list',
        //         'module' => 'coupon'
        //     ],
        //     [
        //         'guard_name' => 'admin'
        //     ]
        // );

        // Permission::updateOrCreate(
        //     [
        //         'name' => 'coupons create',
        //         'module' => 'coupon'
        //     ],
        //     [
        //         'guard_name' => 'admin'
        //     ]
        // );

        // Permission::updateOrCreate(
        //     [
        //         'name' => 'coupons update',
        //         'module' => 'coupon'
        //     ],
        //     [
        //         'guard_name' => 'admin'
        //     ]
        // );

        Permission::updateOrCreate(
            [
                'name' => 'hotels list',
                'module' => 'hotels'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotels show',
                'module' => 'hotels'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotels booking',
                'module' => 'hotels'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'hotels checkout',
                'module' => 'hotels'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'rooms list',
                'module' => 'room'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'rooms update',
                'module' => 'room'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tours list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tours details',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'tours checkout',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya point list',
                'module' => 'masayapoints'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'masaya point purchase',
                'module' => 'masayapoints'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'storage setting list',
                'module' => 'storagesetting'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'storage setting create',
                'module' => 'storagesetting'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail create',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail list',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail edit',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail delete',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail templates create',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail templates edit',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail templates list',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'mail templates delete',
                'module' => 'mailtemplates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'Community Management',
                'module' => 'Community'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        // Assign Restaurant Manager permissions to roles
        $superAdminRole = Role::where('name', 'Super Admin')->first();

        if ($superAdminRole) {
            $permissions = Permission::where('guard_name', 'admin')->get();
            foreach ($permissions as $permission) {
                $superAdminRole->givePermissionTo($permission);
            }
        }
    }
}
