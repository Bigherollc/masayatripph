<?php

namespace Modules\Membership\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;

class MembershipPlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    	//Membership Plans
    	$bronze = MembershipPlan::create([
    		'name' => 'Bronze',
            'description' => '',
            'discount_rate' => 5.00,
            'points_multiplier' => 1,
            'annual_threshold' => 0
    	]);

    	$silver = MembershipPlan::create([
    		'name' => 'Silver',
    		'description' => '250,000',
	        'discount_rate' => 10.00,
	        'points_multiplier' => 2,
            'annual_threshold' => 250000
    	]);

    	$gold = MembershipPlan::create([
    		'name' => 'Gold',
            'description' => '750,000',
            'discount_rate' => 15.00,
            'points_multiplier' => 3,
            'annual_threshold' => 750000
    	]);

    	$platinum = MembershipPlan::create([
    		'name' => 'Platinum',
            'description' => '1,750,000',
            'discount_rate' => 20.00,
            'points_multiplier' => 5,
            'annual_threshold' => 1750000
    	]);

    	//Membership Privileges
    	$memberPoints = MembershipPrivilege::create([
    		'name' => 'Member Welcome Points (100 Points)',
    		'description' => 'Member Welcome Points (100 Points)',
    		'icon' => 'fa fa-credit-card'
    	]);

    	$memberSetup = MembershipPrivilege::create([
    		'name' => 'Member Step up to next tier earns  X2 from the welcome points',
    		'description' => 'Silver earns +200 \n 
    						  Gold earns +400 \n
							  Platinum earns +800',
    		'icon' => 'fa fa-address-card'
    	]);

    	$memberDiscountVoucher = MembershipPrivilege::create([
    		'name' => 'Discount Voucher (2% in product and Services one time and limited time period)',
    		'description' => 'Discount Voucher (2% in product and Services one time and limited time period)',
    		'icon' => 'fa fa-tag'
    	]);

    	$memberHotelVoucher = MembershipPrivilege::create([
    		'name' => 'Hotel Voucher (Overnight stay in a lead in room type of 5 Star Hotel with Breakfast for 2)',
    		'description' => 'Hotel Voucher (Overnight stay in a lead in room type of 5 Star Hotel with Breakfast for 2)',
    		'icon' => 'fa fa-building'
    	]);

    	$memberAirportLounge = MembershipPrivilege::create([
    		'name' => 'Airport Lounge (3x # of passes)',
    		'description' => 'Airport Lounge (3x # of passes)',
    		'icon' => 'fa fa-plane-departure'
    	]);

    	$memberRestaurantAndMallDiscount = MembershipPrivilege::create([
    		'name' => 'Restaurant & Mall Discount (5%)',
    		'description' => 'Restaurant & Mall Discount (5%)',
    		'icon' => 'fa fa-home'
    	]);

    	$memberOnlineDiscount = MembershipPrivilege::create([
    		'name' => '70% Discount online cost',
    		'description' => '70% Discount online cost',
    		'icon' => 'fa fa-bed'
    	]);

    	$memberHotelVouchers = MembershipPrivilege::create([
    		'name' => 'Hotel Voucher (1 Night stay in a next room category level, 5 Star Hotel with Breakfast for 2) choices of hotels are limited ',
    		'description' => 'Hotel Voucher (1 Night stay in a next room category level, 5 Star Hotel with Breakfast for 2) choices of hotels are limited ',
    		'icon' => 'fa fa-tags'
    	]);

    	$memberAirportLounges = MembershipPrivilege::create([
    		'name' => 'Airport Lounge (6x/ year number of passes) ',
    		'description' => 'Airport Lounge (6x/ year number of passes) ',
    		'icon' => 'fa fa-plane'
    	]);

    	$memberRestaurantDiscount = MembershipPrivilege::create([
    		'name' => 'Restaurant Discount (10%)',
    		'description' => 'Restaurant Discount (10%)',
    		'icon' => 'fa fa-utensils'
    	]);

    	//Tagging of membership plan and privileges
    	$bronze->privileges()->sync([
    		$memberPoints->id,
    		$memberDiscountVoucher->id
    	]);

    	$silver->privileges()->sync([
    		$memberSetup->id,
    		$memberHotelVoucher->id,
    		$memberRestaurantAndMallDiscount->id,
    		$memberOnlineDiscount->id,
    		$memberAirportLounge->id
    	]);

    	$gold->privileges()->sync([
    		$memberSetup->id,
    		$memberHotelVouchers->id,
    		$memberAirportLounges->id,
    		$memberRestaurantDiscount->id
    	]);

    	$platinum->privileges()->sync([
    		$memberSetup->id,
    		$memberDiscountVoucher->id,
    		$memberHotelVoucher->id,
    		$memberAirportLounge->id,
    		$memberRestaurantAndMallDiscount->id,
    		$memberOnlineDiscount->id,
    		$memberHotelVouchers->id,
    		$memberAirportLounges->id,
    		$memberRestaurantDiscount->id
    	]);
    }
}
