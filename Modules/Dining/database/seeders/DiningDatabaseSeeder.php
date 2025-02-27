<?php

namespace Modules\Dining\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Dining\Database\Seeders\RestaurantSeeder;
use Modules\Dining\Database\Seeders\SeedFakeCategoryFoodSeeder;
use Modules\Dining\Database\Seeders\SeedFakeFranchisesSeeder;

class DiningDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RestaurantSeeder::class,
            // SeedFakeCategoryFoodSeeder::class,
            // SeedFakeFranchisesSeeder::class,
        ]);

        DB::table('franchise')->insert([
            'name' => fake()->name(),
            'is_active' => fake()->boolean(),
            'created_at' => fake()->dateTime(),
            'updated_at' => null,
        ]);
    }
}
