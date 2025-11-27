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
            // SeedFakeFranchisesSeeder::class,
            // SeedFakeCategoryFoodSeeder::class,
            RestaurantSeeder::class,
        ]);
    }
}
