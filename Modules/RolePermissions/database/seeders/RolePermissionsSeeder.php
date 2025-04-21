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
    	$superAdmin = Role::create([
    		'name' => 'Super Admin'
    	]);

    	$admin = Role::create([
    		'name' => 'Admin'
    	]);

    	$staff = Role::create([
    		'name' => 'Staff'
    	]);

    	$contributor  = Role::create([
    		'name' => 'Contributor'
    	]);

    	$moderator  = Role::create([
    		'name' => 'Moderator'
    	]);

        //Permissions
        //Dashboard
        $dashboardHotelsReport = Permission::create([
            'name' => 'hotels report',
            'module' => 'dashboard'
        ]);

        $dashboardHotelsGenerateReport = Permission::create([
            'name' => 'hotels generate report',
            'module' => 'dashboard'
        ]);

        $dashboardTourPackagesReport = Permission::create([
            'name' => 'tour packages report',
            'module' => 'dashboard'
        ]);

        //Hotel Management
        $hotelManagementList = Permission::create([
            'name' => 'hotel management list',
            'module' => 'hotel management'
        ]);

        $hotelManagementCreate = Permission::create([
            'name' => 'hotel management create',
            'module' => 'hotel management'
        ]);

        $hotelManagementUpdate = Permission::create([
            'name' => 'hotel management update',
            'module' => 'hotel management'
        ]);

        $hotelManagementUpdateStatus = Permission::create([
            'name' => 'hotel management update status',
            'module' => 'hotel management'
        ]);

        $hotelManagementDelete = Permission::create([
            'name' => 'hotel management delete',
            'module' => 'hotel management'
        ]);

        $hotelUserList = Permission::create([
            'name' => 'hotel user list',
            'module' => 'hotel management'
        ]);

        $hotelUserCreate = Permission::create([
            'name' => 'hotel user create',
            'module' => 'hotel management'
        ]);

        $hotelUserUpdate = Permission::create([
            'name' => 'hotel user update',
            'module' => 'hotel management'
        ]);

        $hotelUserApproval = Permission::create([
            'name' => 'hotel user approval',
            'module' => 'hotel management'
        ]);

        $hotelBookingsList = Permission::create([
            'name' => 'hotel booking list',
            'module' => 'hotel management'
        ]);

        //Tours
        $toursList = Permission::create([
            'name' => 'tours list',
            'module' => 'tours'
        ]);

        $toursCreate = Permission::create([
            'name' => 'tours create',
            'module' => 'tours'
        ]);

        $toursUpdate = Permission::create([
            'name' => 'tours update',
            'module' => 'tours'
        ]);

        $toursDelete = Permission::create([
            'name' => 'tours delete',
            'module' => 'tours'
        ]);

        $voucherSalesList = Permission::create([
            'name' => 'voucher sales list',
            'module' => 'tours'
        ]);

        $voucherSalesManageStatus = Permission::create([
            'name' => 'voucher sales manage status',
            'module' => 'tours'
        ]);

        $tourVoucherUserReviewsList = Permission::create([
            'name' => 'tour voucher user reviews list',
            'module' => 'tours'
        ]);

        $tourVoucherUserReviewsCreate = Permission::create([
            'name' => 'tour voucher user reviews create',
            'module' => 'tours'
        ]);

        //Dining
        $restaurantList = Permission::create([
            'name' => 'restaurant list',
            'module' => 'dining'
        ]);

        $restaurantCreate = Permission::create([
            'name' => 'restaurant create',
            'module' => 'dining'
        ]);

        $restaurantUpdate = Permission::create([
            'name' => 'restaurant update',
            'module' => 'dining'
        ]);

        $restaurantManageStatus = Permission::create([
            'name' => 'restaurant manage status',
            'module' => 'dining'
        ]);

        $restaurantDelete = Permission::create([
            'name' => 'restaurant delete',
            'module' => 'dining'
        ]);

        $diningVoucherList = Permission::create([
            'name' => 'dining voucher list',
            'module' => 'dining'
        ]);

        $diningVoucherCreate = Permission::create([
            'name' => 'dining voucher create',
            'module' => 'dining'
        ]);

        $diningVoucherUpdate = Permission::create([
            'name' => 'dining voucher update',
            'module' => 'dining'
        ]);

        $diningVoucherManageStatus = Permission::create([
            'name' => 'dining voucher manage status',
            'module' => 'dining'
        ]);

        $diningVoucherDelete = Permission::create([
            'name' => 'dining voucher delete',
            'module' => 'dining'
        ]);

        //Transportation
        $transportationCategoryList = Permission::create([
            'name' => 'transportation category list',
            'module' => 'transportation'
        ]);

        $transportationCategoryCreate = Permission::create([
            'name' => 'transportation category create',
            'module' => 'transportation'
        ]);

        $transportationCategoryUpdate = Permission::create([
            'name' => 'transportation category update',
            'module' => 'transportation'
        ]);

        $transportationCategoryDelete = Permission::create([
            'name' => 'transportation category delete',
            'module' => 'transportation'
        ]);

        $transportationVoucherList = Permission::create([
            'name' => 'transportation voucher list',
            'module' => 'transportation'
        ]);

        $transportationVoucherCreate = Permission::create([
            'name' => 'transportation voucher create',
            'module' => 'transportation'
        ]);

        $transportationVoucherUpdate = Permission::create([
            'name' => 'transportation voucher update',
            'module' => 'transportation'
        ]);

        $transportationVoucherManageStatus = Permission::create([
            'name' => 'transportation voucher manage status',
            'module' => 'transportation'
        ]);

        $transportationVoucherDelete = Permission::create([
            'name' => 'transportation voucher delete',
            'module' => 'transportation'
        ]);

        $transportationVoucherUserReviewsList = Permission::create([
            'name' => 'transportation voucher user reviews list',
            'module' => 'transportation'
        ]);

        $transportationvoucherUserReviewsCreate = Permission::create([
            'name' => 'transportation voucher user reviews create',
            'module' => 'transportation'
        ]);

        //Visa
        $visaTypeList = Permission::create([
            'name' => 'visa type list',
            'module' => 'visa'
        ]);

        $visaTypeCreate = Permission::create([
            'name' => 'visa type create',
            'module' => 'visa'
        ]);

        $visaTypeUpdate = Permission::create([
            'name' => 'visa type update',
            'module' => 'visa'
        ]);

        $visaTypeDelete = Permission::create([
            'name' => 'visa type delete',
            'module' => 'visa'
        ]);

        $applicationTypeList = Permission::create([
            'name' => 'application type list',
            'module' => 'visa'
        ]);

        $applicationTypeCreate = Permission::create([
            'name' => 'application type create',
            'module' => 'visa'
        ]);

        $applicationTypeUpdate = Permission::create([
            'name' => 'application type update',
            'module' => 'visa'
        ]);

        $applicationTypeDelete = Permission::create([
            'name' => 'application type delete',
            'module' => 'visa'
        ]);

        $faqList = Permission::create([
            'name' => 'faq list',
            'module' => 'visa'
        ]);

        $faqCreate = Permission::create([
            'name' => 'faq create',
            'module' => 'visa'
        ]);

        $faqUpdate = Permission::create([
            'name' => 'faq update',
            'module' => 'visa'
        ]);

        $faqDelete = Permission::create([
            'name' => 'faq delete',
            'module' => 'visa'
        ]);

        $visaVoucherList = Permission::create([
            'name' => 'visa voucher list',
            'module' => 'visa'
        ]);

        $visaVoucherCreate = Permission::create([
            'name' => 'visa voucher create',
            'module' => 'visa'
        ]);

        $visaVoucherUpdate = Permission::create([
            'name' => 'visa voucher update',
            'module' => 'visa'
        ]);

        $visaVoucherManageStatus = Permission::create([
            'name' => 'visa voucher manage status',
            'module' => 'visa'
        ]);

        $visaVoucherDelete = Permission::create([
            'name' => 'visa voucher delete',
            'module' => 'visa'
        ]);

        $visaVoucherUserReviewsList = Permission::create([
            'name' => 'visa voucher user reviews list',
            'module' => 'visa'
        ]);

        $visaVoucherUserReviewsCreate = Permission::create([
            'name' => 'visa voucher user reviews create',
            'module' => 'visa'
        ]);
        
        //Coupon Management
        $couponsList = Permission::create([
            'name' => 'coupons list',
            'module' => 'coupon management'
        ]);

        $couponsCreate = Permission::create([
            'name' => 'coupons create',
            'module' => 'coupon management'
        ]);

        $couponsUpdate = Permission::create([
            'name' => 'coupons update',
            'module' => 'coupon management'
        ]);

        $couponsDelete = Permission::create([
            'name' => 'coupons delete',
            'module' => 'coupon management'
        ]);

        $couponCategoriesList = Permission::create([
            'name' => 'coupon categories list',
            'module' => 'coupon management'
        ]);

        $couponCategoriesCreate = Permission::create([
            'name' => 'coupon categories create',
            'module' => 'coupon management'
        ]);

        $couponCategoriesUpdate = Permission::create([
            'name' => 'coupon categories update',
            'module' => 'coupon management'
        ]);

        $couponCategoriesDelete = Permission::create([
            'name' => 'coupon categories delete',
            'module' => 'coupon management'
        ]);

        //Transactions

        $hotelTransactionsList = Permission::create([
            'name' => 'hotel transactions list',
            'module' => 'transactions'
        ]);

        $hotelTransactionsView = Permission::create([
            'name' => 'hotel transactions view',
            'module' => 'transactions'
        ]);

        $hotelTransactionsCreate = Permission::create([
            'name' => 'hotel transactions create',
            'module' => 'transactions'
        ]);

        $hotelTransactionsManageStatus = Permission::create([
            'name' => 'hotel transactions manage status',
            'module' => 'transactions'
        ]);

        $hotelTransactionsUpdate = Permission::create([
            'name' => 'hotel transactions update',
            'module' => 'transactions'
        ]);

        $hotelTransactionsDelete = Permission::create([
            'name' => 'hotel transactions delete',
            'module' => 'transactions'
        ]);

        $tourTransactionsList = Permission::create([
            'name' => 'tour transactions list',
            'module' => 'transactions'
        ]);

        $tourTransactionsUpdate = Permission::create([
            'name' => 'tour transactions update',
            'module' => 'transactions'
        ]);

        $diningTransactionsList = Permission::create([
            'name' => 'dining transactions list',
            'module' => 'transactions'
        ]);

        $diningTransactionsView = Permission::create([
            'name' => 'dining transactions view',
            'module' => 'transactions'
        ]);

        $diningTransactionsCreate = Permission::create([
            'name' => 'dining transactions create',
            'module' => 'transactions'
        ]);

        $diningTransactionsManageStatus = Permission::create([
            'name' => 'dining transactions manage status',
            'module' => 'transactions'
        ]);

        $diningTransactionsUpdate = Permission::create([
            'name' => 'dining transactions update',
            'module' => 'transactions'
        ]);

        $diningTransactionsDelete = Permission::create([
            'name' => 'dining transactions delete',
            'module' => 'transactions'
        ]);

        $transportationTransactionsList = Permission::create([
            'name' => 'transportation transactions list',
            'module' => 'transactions'
        ]);

        $transportationTransactionsView = Permission::create([
            'name' => 'transportation transactions view',
            'module' => 'transactions'
        ]);

        $transportationTransactionsCreate = Permission::create([
            'name' => 'transportation transactions create',
            'module' => 'transactions'
        ]);

        $transportationTransactionsManageStatus = Permission::create([
            'name' => 'transportation transactions manage status',
            'module' => 'transactions'
        ]);

        $transportationTransactionsUpdate = Permission::create([
            'name' => 'transportation transactions update',
            'module' => 'transactions'
        ]);

        $transportationTransactionsDelete = Permission::create([
            'name' => 'transportation transactions delete',
            'module' => 'transactions'
        ]);

        $visaTransactionsList = Permission::create([
            'name' => 'visa transactions list',
            'module' => 'transactions'
        ]);

        $visaTransactionsCreate = Permission::create([
            'name' => 'visa transactions create',
            'module' => 'transactions'
        ]);

        $visaTransactionsUpdate = Permission::create([
            'name' => 'visa transactions update',
            'module' => 'transactions'
        ]);

        $visaTransactionsDelete = Permission::create([
            'name' => 'visa transactions delete',
            'module' => 'transactions'
        ]);

        //Users
        $usersList = Permission::create([
            'name' => 'users list',
            'module' => 'users'
        ]);

        $usersCreate = Permission::create([
            'name' => 'users create',
            'module' => 'users'
        ]);

        $usersUpdate = Permission::create([
            'name' => 'users update',
            'module' => 'users'
        ]);

        $usersManageStatus = Permission::create([
            'name' => 'users manage status',
            'module' => 'users'
        ]);

        $usersReset = Permission::create([
            'name' => 'users reset',
            'module' => 'users'
        ]);

        $usersDelete = Permission::create([
            'name' => 'users delete',
            'module' => 'users'
        ]);


        //Memberships
        $membershipPlansList = Permission::create([
            'name' => 'membership plans list',
            'module' => 'memberships'
        ]);

        $membershipPlansCreate = Permission::create([
            'name' => 'membership plans create',
            'module' => 'memberships'
        ]);

        $membershipPlansUpdate = Permission::create([
            'name' => 'membership plans update',
            'module' => 'memberships'
        ]);

        $membershipPlansDelete = Permission::create([
            'name' => 'membership plans delete',
            'module' => 'memberships'
        ]);

        $membershipPrivilegesList = Permission::create([
            'name' => 'membership privileges list',
            'module' => 'memberships'
        ]);

        $membershipPrivilegesCreate = Permission::create([
            'name' => 'membership privileges create',
            'module' => 'memberships'
        ]);

        $membershipPrivilegesUpdate = Permission::create([
            'name' => 'membership privileges update',
            'module' => 'memberships'
        ]);

        $membershipPrivilegesDelete = Permission::create([
            'name' => 'membership privileges delete',
            'module' => 'memberships'
        ]);

        $membershipUsersList = Permission::create([
            'name' => 'membership users list',
            'module' => 'memberships'
        ]);

        $membershipUsersCreate = Permission::create([
            'name' => 'membership users create',
            'module' => 'memberships'
        ]);

        $membershipUsersUpdate = Permission::create([
            'name' => 'membership users update',
            'module' => 'memberships'
        ]);

        $membershipUsersDelete = Permission::create([
            'name' => 'membership users delete',
            'module' => 'memberships'
        ]);

        $membershipSettingsList = Permission::create([
            'name' => 'membership settings list',
            'module' => 'memberships'
        ]);

        $membershipSettingsUpdate = Permission::create([
            'name' => 'membership settings update',
            'module' => 'memberships'
        ]);

        //Users Management
        $rolesList = Permission::create([
            'name' => 'roles list',
            'module' => 'users management'
        ]);

        $rolesCreate = Permission::create([
            'name' => 'roles create',
            'module' => 'users management'
        ]);

        $rolesUpdate = Permission::create([
            'name' => 'roles update',
            'module' => 'users management'
        ]);

        $rolesDelete = Permission::create([
            'name' => 'roles delete',
            'module' => 'users management'
        ]);

        $userRolesList = Permission::create([
            'name' => 'user roles list',
            'module' => 'users management'
        ]);

        $userRolesCreate = Permission::create([
            'name' => 'user roles create',
            'module' => 'users management'
        ]);

        $userRolesUpdate = Permission::create([
            'name' => 'user roles update',
            'module' => 'users management'
        ]);

        $userRolesDelete = Permission::create([
            'name' => 'user roles delete',
            'module' => 'users management'
        ]);

        //Masaya Points
        $masayaPointOrdersList = Permission::create([
            'name' => 'masaya points order list',
            'module' => 'masaya points'
        ]);

        $masayaPointOrdersCreate = Permission::create([
            'name' => 'masaya points order create',
            'module' => 'masaya points'
        ]);

        $masayaPointOrdersUpdate = Permission::create([
            'name' => 'masaya points order update',
            'module' => 'masaya points'
        ]);

        $masayaPointOrdersDelete = Permission::create([
            'name' => 'masaya points order delete',
            'module' => 'masaya points'
        ]);

        $masayaTransactionsList = Permission::create([
            'name' => 'masaya transaction list',
            'module' => 'masaya points'
        ]);

        $masayaPointPricesList = Permission::create([
            'name' => 'masaya points prices list',
            'module' => 'masaya points'
        ]);

        $masayaPointPricesCreate = Permission::create([
            'name' => 'masaya points prices create',
            'module' => 'masaya points'
        ]);

        $masayaPointPricesUpdate = Permission::create([
            'name' => 'masaya points prices update',
            'module' => 'masaya points'
        ]);

        $masayaPointPricesDelete = Permission::create([
            'name' => 'masaya points prices delete',
            'module' => 'masaya points'
        ]);

        $masayaPointSettingsList = Permission::create([
            'name' => 'masaya points settings list',
            'module' => 'masaya points'
        ]);

        $masayaPointSettingsUpdate = Permission::create([
            'name' => 'masaya points settings update',
            'module' => 'masaya points'
        ]);

        //Email Templates
        $emailTemplatesList = Permission::create([
            'name' => 'email templates list',
            'module' => 'email templates'
        ]);

        $emailTemplatesCreate = Permission::create([
            'name' => 'email templates create',
            'module' => 'email templates'
        ]);

        $emailTemplatesUpdate = Permission::create([
            'name' => 'email templates update',
            'module' => 'email templates'
        ]);

        $emailTemplatesSendTest = Permission::create([
            'name' => 'email templates send test',
            'module' => 'email templates'
        ]);

        $emailTemplatesManageTagsDelete = Permission::create([
            'name' => 'email templates manage tags',
            'module' => 'email templates'
        ]);
    }
}
