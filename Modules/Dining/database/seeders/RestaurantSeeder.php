<?php

namespace Modules\Dining\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\Menu;
use Modules\Dining\Models\RestaurantSchedule;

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
                Menu::factory()->count(rand(3, 10))->create(['restaurant_id' => $restaurant->id]);
                RestaurantSchedule::factory()->count(7)->create(['restaurant_id' => $restaurant->id]);
            });
    }
}
