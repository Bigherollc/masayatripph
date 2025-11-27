<?php

namespace Modules\Dining\Database\Seeders;

// use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Dining\Models\Restaurant;
// use Modules\Dining\Models\Menu;
use Modules\Dining\Models\RestaurantImage;
use Modules\Dining\Models\RestaurantSchedule;
use Modules\Dining\Models\VoucherRestaurant;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Restaurant::factory()
            ->count(100)
            ->create()
            ->each(function ($restaurant) {
                // Generate Menus
                // Menu::factory()->count(rand(3, 10))->create([
                //     'restaurant_id' => $restaurant->id
                // ]);

                // Generate Restaurant Schedules (7 for each day)
                RestaurantImage::factory()->count(5)->create([
                    'restaurant_id' => $restaurant->id
                ]);
                
                // Generate Restaurant Schedules (7 for each day)
                RestaurantSchedule::factory()->count(7)->create([
                    'restaurant_id' => $restaurant->id
                ]);

                // Generate Vouchers
                VoucherRestaurant::factory()->count(rand(3, 5))->create([
                    'restaurant_id' => $restaurant->id,
                ]);
            });
    }
}
