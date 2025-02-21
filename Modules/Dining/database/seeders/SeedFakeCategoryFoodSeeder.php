<?php

namespace Modules\Dining\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Dining\Models\CategoryFood;

class SeedFakeCategoryFoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CategoryFood::factory()
            ->count(20)
            ->create();
    }
}
