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
                'guard_name' => 'admin'
            ]
        );

    	$admin = Role::updateOrCreate(
            [
                'name' => 'Admin'
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

    	$staff = Role::updateOrCreate(
            [
                'name' => 'Staff',
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

    	$contributor  = Role::updateOrCreate(
            [
                'name' => 'Contributor'
    	    ],
            [
                'guard_name' => 'admin'
            ]
        );

    	$moderator  = Role::updateOrCreate(
            [
                'name' => 'Moderator'
    	    ],
            [
                'guard_name' => 'admin'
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
                'guard_name' => 'admin'
            ]
        );

        $dashboardHotelsGenerateReport = Permission::updateOrCreate(
            [
                'name' => 'hotels generate report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $dashboardTourPackagesReport = Permission::updateOrCreate(
            [
                'name' => 'tour packages report',
                'module' => 'dashboard'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Hotel Management
        $hotelManagementList = Permission::updateOrCreate(
            [
                'name' => 'hotel management list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelManagementCreate = Permission::updateOrCreate(
            [
                'name' => 'hotel management create',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelManagementUpdate = Permission::updateOrCreate(
            [
                'name' => 'hotel management update',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelManagementUpdateStatus = Permission::updateOrCreate(
            [
                'name' => 'hotel management update status',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelManagementDelete = Permission::updateOrCreate(
            [
                'name' => 'hotel management delete',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelUserList = Permission::updateOrCreate(
            [
                'name' => 'hotel user list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelUserCreate = Permission::updateOrCreate(
            [
                'name' => 'hotel user create',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelUserUpdate = Permission::updateOrCreate(
            [
                'name' => 'hotel user update',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelUserApproval = Permission::updateOrCreate(
            [
                'name' => 'hotel user approval',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelBookingsList = Permission::updateOrCreate(
            [
                'name' => 'hotel booking list',
                'module' => 'hotel management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Tours
        $toursList = Permission::updateOrCreate(
            [
                'name' => 'tours list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $toursCreate = Permission::updateOrCreate(
            [
                'name' => 'tours create',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $toursUpdate = Permission::updateOrCreate(
            [
                'name' => 'tours update',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $toursDelete = Permission::updateOrCreate(
            [
                'name' => 'tours delete',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $voucherSalesList = Permission::updateOrCreate(
            [
                'name' => 'voucher sales list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $voucherSalesManageStatus = Permission::updateOrCreate(
            [
                'name' => 'voucher sales manage status',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $tourVoucherUserReviewsList = Permission::updateOrCreate(
            [
                'name' => 'tour voucher user reviews list',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $tourVoucherUserReviewsCreate = Permission::updateOrCreate(
            [
                'name' => 'tour voucher user reviews create',
                'module' => 'tours'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Dining
        $restaurantList = Permission::updateOrCreate(
            [
                'name' => 'restaurant list',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $restaurantCreate = Permission::updateOrCreate(
            [
                'name' => 'restaurant create',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $restaurantUpdate = Permission::updateOrCreate(
            [
                'name' => 'restaurant update',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $restaurantManageStatus = Permission::updateOrCreate(
            [
                'name' => 'restaurant manage status',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $restaurantDelete = Permission::updateOrCreate(
            [
                'name' => 'restaurant delete',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningVoucherList = Permission::updateOrCreate(
            [
                'name' => 'dining voucher list',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningVoucherCreate = Permission::updateOrCreate(
            [
                'name' => 'dining voucher create',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningVoucherUpdate = Permission::updateOrCreate(
            [
                'name' => 'dining voucher update',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningVoucherManageStatus = Permission::updateOrCreate(
            [
                'name' => 'dining voucher manage status',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningVoucherDelete = Permission::updateOrCreate(
            [
                'name' => 'dining voucher delete',
                'module' => 'dining'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Transportation
        $transportationCategoryList = Permission::updateOrCreate(
            [
                'name' => 'transportation category list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationCategoryCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation category create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationCategoryUpdate = Permission::updateOrCreate(
            [
                'name' => 'transportation category update',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationCategoryDelete = Permission::updateOrCreate(
            [
                'name' => 'transportation category delete',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationVoucherList = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationVoucherCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationVoucherUpdate = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher update',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationVoucherManageStatus = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher manage status',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationVoucherDelete = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher delete',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationVoucherUserReviewsList = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher user reviews list',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationvoucherUserReviewsCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation voucher user reviews create',
                'module' => 'transportation'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Visa
        $visaTypeList = Permission::updateOrCreate(
            [
                'name' => 'visa type list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaTypeCreate = Permission::updateOrCreate(
            [
                'name' => 'visa type create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaTypeUpdate = Permission::updateOrCreate(
            [
                'name' => 'visa type update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaTypeDelete = Permission::updateOrCreate(
            [
                'name' => 'visa type delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $applicationTypeList = Permission::updateOrCreate(
            [
                'name' => 'application type list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $applicationTypeCreate = Permission::updateOrCreate(
            [
                'name' => 'application type create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $applicationTypeUpdate = Permission::updateOrCreate(
            [
                'name' => 'application type update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $applicationTypeDelete = Permission::updateOrCreate(
            [
                'name' => 'application type delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $faqList = Permission::updateOrCreate(
            [
                'name' => 'faq list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $faqCreate = Permission::updateOrCreate(
            [
                'name' => 'faq create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $faqUpdate = Permission::updateOrCreate(
            [
                'name' => 'faq update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $faqDelete = Permission::updateOrCreate(
            [
                'name' => 'faq delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaVoucherList = Permission::updateOrCreate(
            [
                'name' => 'visa voucher list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaVoucherCreate = Permission::updateOrCreate(
            [
                'name' => 'visa voucher create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaVoucherUpdate = Permission::updateOrCreate(
            [
                'name' => 'visa voucher update',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaVoucherManageStatus = Permission::updateOrCreate(
            [
                'name' => 'visa voucher manage status',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaVoucherDelete = Permission::updateOrCreate(
            [
                'name' => 'visa voucher delete',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaVoucherUserReviewsList = Permission::updateOrCreate(
            [
                'name' => 'visa voucher user reviews list',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaVoucherUserReviewsCreate = Permission::updateOrCreate(
            [
                'name' => 'visa voucher user reviews create',
                'module' => 'visa'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Coupon Management
        $couponsList = Permission::updateOrCreate(
            [
                'name' => 'coupons list',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $couponsCreate = Permission::updateOrCreate(
            [
                'name' => 'coupons create',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $couponsUpdate = Permission::updateOrCreate(
            [
                'name' => 'coupons update',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $couponsDelete = Permission::updateOrCreate(
            [
                'name' => 'coupons delete',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $couponCategoriesList = Permission::updateOrCreate(
            [
                'name' => 'coupon categories list',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $couponCategoriesCreate = Permission::updateOrCreate(
            [
                'name' => 'coupon categories create',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $couponCategoriesUpdate = Permission::updateOrCreate(
            [
                'name' => 'coupon categories update',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $couponCategoriesDelete = Permission::updateOrCreate(
            [
                'name' => 'coupon categories delete',
                'module' => 'coupon management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Transactions

        $hotelTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelTransactionsView = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelTransactionsManageStatus = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $hotelTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'hotel transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $tourTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'tour transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $tourTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'tour transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'dining transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningTransactionsView = Permission::updateOrCreate(
            [
                'name' => 'dining transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'dining transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningTransactionsManageStatus = Permission::updateOrCreate(
            [
                'name' => 'dining transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'dining transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $diningTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'dining transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationTransactionsView = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions view',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationTransactionsManageStatus = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions manage status',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $transportationTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'transportation transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'visa transactions list',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaTransactionsCreate = Permission::updateOrCreate(
            [
                'name' => 'visa transactions create',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaTransactionsUpdate = Permission::updateOrCreate(
            [
                'name' => 'visa transactions update',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $visaTransactionsDelete = Permission::updateOrCreate(
            [
                'name' => 'visa transactions delete',
                'module' => 'transactions'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Users
        $usersList = Permission::updateOrCreate(
            [
                'name' => 'users list',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $usersCreate = Permission::updateOrCreate(
            [
                'name' => 'users create',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $usersUpdate = Permission::updateOrCreate(
            [
                'name' => 'users update',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $usersManageStatus = Permission::updateOrCreate(
            [
                'name' => 'users manage status',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $usersReset = Permission::updateOrCreate(
            [
                'name' => 'users reset',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $usersDelete = Permission::updateOrCreate(
            [
                'name' => 'users delete',
                'module' => 'users'
            ],
            [
                'guard_name' => 'admin'
            ]
        );


        //Memberships
        $membershipPlansList = Permission::updateOrCreate(
            [
                'name' => 'membership plans list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipPlansCreate = Permission::updateOrCreate(
            [
                'name' => 'membership plans create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipPlansUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership plans update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipPlansDelete = Permission::updateOrCreate(
            [
                'name' => 'membership plans delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipPrivilegesList = Permission::updateOrCreate(
            [
                'name' => 'membership privileges list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipPrivilegesCreate = Permission::updateOrCreate(
            [
                'name' => 'membership privileges create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipPrivilegesUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership privileges update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipPrivilegesDelete = Permission::updateOrCreate(
            [
                'name' => 'membership privileges delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipUsersList = Permission::updateOrCreate(
            [
                'name' => 'membership users list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipUsersCreate = Permission::updateOrCreate(
            [
                'name' => 'membership users create',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipUsersUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership users update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipUsersDelete = Permission::updateOrCreate(
            [
                'name' => 'membership users delete',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipSettingsList = Permission::updateOrCreate(
            [
                'name' => 'membership settings list',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $membershipSettingsUpdate = Permission::updateOrCreate(
            [
                'name' => 'membership settings update',
                'module' => 'memberships'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Users Management
        $rolesList = Permission::updateOrCreate(
            [
                'name' => 'roles list',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $rolesCreate = Permission::updateOrCreate(
            [
                'name' => 'roles create',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $rolesUpdate = Permission::updateOrCreate(
            [
                'name' => 'roles update',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $rolesDelete = Permission::updateOrCreate(
            [
                'name' => 'roles delete',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $userRolesList = Permission::updateOrCreate(
            [
                'name' => 'user roles list',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $userRolesCreate = Permission::updateOrCreate(
            [
                'name' => 'user roles create',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $userRolesUpdate = Permission::updateOrCreate(
            [
                'name' => 'user roles update',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $userRolesDelete = Permission::updateOrCreate(
            [
                'name' => 'user roles delete',
                'module' => 'users management'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Masaya Points
        $masayaPointOrdersList = Permission::updateOrCreate(
            [
                'name' => 'masaya points order list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointOrdersCreate = Permission::updateOrCreate(
            [
                'name' => 'masaya points order create',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointOrdersUpdate = Permission::updateOrCreate(
            [
                'name' => 'masaya points order update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointOrdersDelete = Permission::updateOrCreate(
            [
                'name' => 'masaya points order delete',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaTransactionsList = Permission::updateOrCreate(
            [
                'name' => 'masaya transaction list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointPricesList = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointPricesCreate = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices create',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointPricesUpdate = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointPricesDelete = Permission::updateOrCreate(
            [
                'name' => 'masaya points prices delete',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointSettingsList = Permission::updateOrCreate(
            [
                'name' => 'masaya points settings list',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $masayaPointSettingsUpdate = Permission::updateOrCreate(
            [
                'name' => 'masaya points settings update',
                'module' => 'masaya points'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        //Email Templates
        $emailTemplatesList = Permission::updateOrCreate(
            [
                'name' => 'email templates list',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $emailTemplatesCreate = Permission::updateOrCreate(
            [
                'name' => 'email templates create',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $emailTemplatesUpdate = Permission::updateOrCreate(
            [
                'name' => 'email templates update',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $emailTemplatesSendTest = Permission::updateOrCreate(
            [
                'name' => 'email templates send test',
                'module' => 'email templates'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        $emailTemplatesManageTagsDelete = Permission::updateOrCreate(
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

        Permission::updateOrCreate(
            [
                'name' => 'coupons list',
                'module' => 'coupon'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupons create',
                'module' => 'coupon'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

        Permission::updateOrCreate(
            [
                'name' => 'coupons update',
                'module' => 'coupon'
            ],
            [
                'guard_name' => 'admin'
            ]
        );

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
    
    }
}
