<?php

namespace Modules\Membership\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Membership\Models\MembershipTier;

class MembershipTiersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $tiers = [
            [
                'name' => MembershipTier::BRONZE,
                'description' => 'Basic membership with limited benefits',
                'discount_rate' => 5.00,
                'points_multiplier' => 1,
                'permissions' => [
                    'book_hotel',
                    'book_tour',
                    'earn_points',
                ]
            ],
            [
                'name' => MembershipTier::SILVER,
                'description' => 'Enhanced membership with more benefits',
                'discount_rate' => 10.00,
                'points_multiplier' => 2,
                'permissions' => [
                    'book_hotel',
                    'book_tour',
                    'earn_points',
                    'access_special_tours',
                    'early_booking',
                ]
            ],
            [
                'name' => MembershipTier::GOLD,
                'description' => 'Premium membership with exclusive benefits',
                'discount_rate' => 15.00,
                'points_multiplier' => 3,
                'permissions' => [
                    'book_hotel',
                    'book_tour',
                    'earn_points',
                    'access_special_tours',
                    'early_booking',
                    'exclusive_deals',
                    'free_cancellation',
                ]
            ],
            [
                'name' => MembershipTier::PLATINUM,
                'description' => 'Highest membership tier with all benefits',
                'discount_rate' => 20.00,
                'points_multiplier' => 5,
                'permissions' => [
                    'book_hotel',
                    'book_tour',
                    'earn_points',
                    'access_special_tours',
                    'early_booking',
                    'exclusive_deals',
                    'free_cancellation',
                    'personal_concierge',
                    'room_upgrades',
                    'priority_support',
                ]
            ],
        ];
        
        foreach ($tiers as $tier) {
            MembershipTier::create($tier);
        }

    }
}
