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
    	$superAdmin = Role::updateOrCreate(
            [
    		  'name' => 'Super Admin'
    	    ],
            [
                'guard_name' => 'web'
            ]
        );

    	$admin = Role::updateOrCreate(
            [
                'name' => 'Admin'
    	    ],
            [
                'guard_name' => 'web'
            ]
        );

    	$staff = Role::updateOrCreate(
            [
                'name' => 'Staff',
    	    ],
            [
                'guard_name' => 'web'
            ]
        );

    	$contributor  = Role::updateOrCreate(
            [
                'name' => 'Contributor'
    	    ],
            [
                'guard_name' => 'web'
            ]
        );

    	$moderator  = Role::updateOrCreate(
            [
                'name' => 'Moderator'
    	    ],
            [
                'guard_name' => 'web'
            ]
        );

        //Permissions
        //Dashboard
        $dashboardHotelsReport = Permission::updateOrCreate(
            [
                'name' => 'hotels report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $dashboardHotelsGenerateReport = Permission::updateOrCreate(
            [
                'name' => 'hotels generate report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $dashboardTourPackagesReport = Permission::updateOrCreate(
            [
                'name' => 'tour packages report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Hotel Management
        $hotelManagementList = Permission::updateOrCreate(
            [
                'name' => 'hotel management list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelManagementCreate = Permission::updateOrCreate(
            [
                'name' => 'hotel management create',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelManagementUpdate = Permission::updateOrCreate(
            [
                'name' => 'hotel management update',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelManagementUpdateStatus = Permission::updateOrCreate(
            [
                'name' => 'hotel management update status',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelManagementDelete = Permission::updateOrCreate(
            [
                'name' => 'hotel management delete',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelUserList = Permission::updateOrCreate(
            [
                'name' => 'hotel user list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelUserCreate = Permission::updateOrCreate(
            [
                'name' => 'hotel user create',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelUserUpdate = Permission::updateOrCreate(
            [
                'name' => 'hotel user update',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelUserApproval = Permission::updateOrCreate(
            [
                'name' => 'hotel user approval',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelBookingsList = Permission::updateOrCreate(
            [
                'name' => 'hotel booking list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Tours
        $toursList = Permission::updateOrCreate(
            [
                'name' => 'tours list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $toursCreate = Permission::updateOrCreate(
            [
                'name' => 'tours create',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $toursUpdate = Permission::updateOrCreate(
            [
                'name' => 'tours update',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $toursDelete = Permission::updateOrCreate(
            [
                'name' => 'tours delete',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $voucherSalesList = Permission::updateOrCreate(
            [
                'name' => 'voucher sales list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $voucherSalesManageStatus = Permission::updateOrCreate(
            [
                'name' => 'voucher sales manage status',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $tourVoucherUserReviewsList = Permission::updateOrCreate(
            [
                'name' => 'tour voucher user reviews list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $tourVoucherUserReviewsCreate = Permission::updateOrCreate(
            [
                'name' => 'tour voucher user reviews create',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Dining
        $restaurantList = Permission::updateOrCreate(
            [
                'name' => 'restaurant list',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $restaurantCreate = Permission::updateOrCreate(
            [
                'name' => 'restaurant create',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $restaurantUpdate = Permission::updateOrCreate(
            [
                'name' => 'restaurant update',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $restaurantManageStatus = Permission::updateOrCreate(
            [
                'name' => 'restaurant manage status',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $restaurantDelete = Permission::updateOrCreate(
            [
                'name' => 'restaurant delete',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningVoucherList = Permission::updateOrCreate(
            [
                'name' => 'dining voucher list',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningVoucherCreate = Permission::updateOrCreate(
            [
                'name' => 'dining voucher create',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningVoucherUpdate = Permission::updateOrCreate(
            [
                'name' => 'dining voucher update',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningVoucherManageStatus = Permission::updateOrCreate(
            [
                'name' => 'dining voucher manage status',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningVoucherDelete = Permission::updateOrCreate(
            [
                'name' => 'dining voucher delete',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Transportation
        $transportationCategoryList = Permission::updateOrCreate(
            [
                'name' => 'transportation category list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationCategoryCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation category create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationCategoryUpdate = Permission::updateOrCreate(
            [
                'name' => 'transportation category update',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationCategoryDelete = Permission::updateOrCreate(
            [
                'name' => 'transportation category delete',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationVoucherList = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationVoucherCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationVoucherUpdate = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher update',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationVoucherManageStatus = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher manage status',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationVoucherDelete = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher delete',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationVoucherUserReviewsList = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher user reviews list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationvoucherUserReviewsCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher user reviews create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Visa
        $visaTypeList = Permission::updateOrCreate(
            [
                'name' => 'visa type list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaTypeCreate = Permission::updateOrCreate(
            [
                'name' => 'visa type create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaTypeUpdate = Permission::updateOrCreate(
            [
                'name' => 'visa type update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaTypeDelete = Permission::updateOrCreate(
            [
                'name' => 'visa type delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $applicationTypeList = Permission::updateOrCreate(
            [
                'name' => 'application type list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $applicationTypeCreate = Permission::updateOrCreate(
            [
                'name' => 'application type create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $applicationTypeUpdate = Permission::updateOrCreate(
            [
                'name' => 'application type update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $applicationTypeDelete = Permission::updateOrCreate(
            [
                'name' => 'application type delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $faqList = Permission::updateOrCreate(
            [
                'name' => 'faq list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $faqCreate = Permission::updateOrCreate(
            [
                'name' => 'faq create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $faqUpdate = Permission::updateOrCreate(
            [
                'name' => 'faq update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $faqDelete = Permission::updateOrCreate(
            [
                'name' => 'faq delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaVoucherList = Permission::updateOrCreate(
            [
                'name' => 'visa voucher list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaVoucherCreate = Permission::updateOrCreate(
            [
                'name' => 'visa voucher create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaVoucherUpdate = Permission::updateOrCreate(
            [
                'name' => 'visa voucher update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaVoucherManageStatus = Permission::updateOrCreate(
            [
                'name' => 'visa voucher manage status',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaVoucherDelete = Permission::updateOrCreate(
            [
                'name' => 'visa voucher delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaVoucherUserReviewsList = Permission::updateOrCreate(
            [
                'name' => 'visa voucher user reviews list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaVoucherUserReviewsCreate = Permission::updateOrCreate(
            [
                'name' => 'visa voucher user reviews create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Coupon Management
        $couponsList = Permission::updateOrCreate(
            [
                'name' => 'coupons list',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $couponsCreate = Permission::updateOrCreate(
            [
                'name' => 'coupons create',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $couponsUpdate = Permission::updateOrCreate(
            [
                'name' => 'coupons update',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $couponsDelete = Permission::updateOrCreate(
            [
                'name' => 'coupons delete',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $couponCategoriesList = Permission::updateOrCreate(
            [
                'name' => 'coupon categories list',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $couponCategoriesCreate = Permission::updateOrCreate(
            [
                'name' => 'coupon categories create',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $couponCategoriesUpdate = Permission::updateOrCreate(
            [
                'name' => 'coupon categories update',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $couponCategoriesDelete = Permission::updateOrCreate(
            [
                'name' => 'coupon categories delete',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Transactions

        $hotelTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelTransactionsView = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelTransactionsManageStatus = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $hotelTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $tourTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'tour transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $tourTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'tour transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'dining transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningTransactionsView = Permission::updateOrCreate(
            [
                'name' => 'dining transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'dining transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningTransactionsManageStatus = Permission::updateOrCreate(
            [
                'name' => 'dining transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'dining transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $diningTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'dining transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationTransactionsView = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationTransactionsManageStatus = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $transportationTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'visa transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'visa transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'visa transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $visaTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'visa transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Users
        $usersList = Permission::updateOrCreate(
            [
                'name' => 'users list',
                'module' => 'users'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $usersCreate = Permission::updateOrCreate(
            [
                'name' => 'users create',
                'module' => 'users'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $usersUpdate = Permission::updateOrCreate(
            [
                'name' => 'users update',
                'module' => 'users'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $usersManageStatus = Permission::updateOrCreate(
            [
                'name' => 'users manage status',
                'module' => 'users'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $usersReset = Permission::updateOrCreate(
            [
                'name' => 'users reset',
                'module' => 'users'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $usersDelete = Permission::updateOrCreate(
            [
                'name' => 'users delete',
                'module' => 'users'
            ],
            [
                'guard_name' => 'web'
            ]
        );


        //Memberships
        $membershipPlansList = Permission::updateOrCreate(
            [
                'name' => 'membership plans list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipPlansCreate = Permission::updateOrCreate(
            [
                'name' => 'membership plans create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipPlansUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership plans update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipPlansDelete = Permission::updateOrCreate(
            [
                'name' => 'membership plans delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipPrivilegesList = Permission::updateOrCreate(
            [
                'name' => 'membership privileges list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipPrivilegesCreate = Permission::updateOrCreate(
            [
                'name' => 'membership privileges create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipPrivilegesUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership privileges update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipPrivilegesDelete = Permission::updateOrCreate(
            [
                'name' => 'membership privileges delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipUsersList = Permission::updateOrCreate(
            [
                'name' => 'membership users list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipUsersCreate = Permission::updateOrCreate(
            [
                'name' => 'membership users create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipUsersUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership users update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipUsersDelete = Permission::updateOrCreate(
            [
                'name' => 'membership users delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipSettingsList = Permission::updateOrCreate(
            [
                'name' => 'membership settings list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $membershipSettingsUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership settings update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Users Management
        $rolesList = Permission::updateOrCreate(
            [
                'name' => 'roles list',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $rolesCreate = Permission::updateOrCreate(
            [
                'name' => 'roles create',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $rolesUpdate = Permission::updateOrCreate(
            [
                'name' => 'roles update',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $rolesDelete = Permission::updateOrCreate(
            [
                'name' => 'roles delete',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $userRolesList = Permission::updateOrCreate(
            [
                'name' => 'user roles list',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $userRolesCreate = Permission::updateOrCreate(
            [
                'name' => 'user roles create',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $userRolesUpdate = Permission::updateOrCreate(
            [
                'name' => 'user roles update',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $userRolesDelete = Permission::updateOrCreate(
            [
                'name' => 'user roles delete',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Masaya Points
        $masayaPointOrdersList = Permission::updateOrCreate(
            [
                'name' => 'masaya points order list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointOrdersCreate = Permission::updateOrCreate(
            [
                'name' => 'masaya points order create',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointOrdersUpdate = Permission::updateOrCreate(
            [
                'name' => 'masaya points order update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointOrdersDelete = Permission::updateOrCreate(
            [
                'name' => 'masaya points order delete',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'masaya transaction list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointPricesList = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointPricesCreate = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices create',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointPricesUpdate = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointPricesDelete = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices delete',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointSettingsList = Permission::updateOrCreate(
            [
                'name' => 'masaya points settings list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $masayaPointSettingsUpdate = Permission::updateOrCreate(
            [
                'name' => 'masaya points settings update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        //Email Templates
        $emailTemplatesList = Permission::updateOrCreate(
            [
                'name' => 'email templates list',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $emailTemplatesCreate = Permission::updateOrCreate(
            [
                'name' => 'email templates create',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $emailTemplatesUpdate = Permission::updateOrCreate(
            [
                'name' => 'email templates update',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $emailTemplatesSendTest = Permission::updateOrCreate(
            [
                'name' => 'email templates send test',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'web'
            ]
        );

        $emailTemplatesManageTagsDelete = Permission::updateOrCreate(
            [
                'name' => 'email templates manage tags',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'web'
            ] 
        );
    
    }
}
