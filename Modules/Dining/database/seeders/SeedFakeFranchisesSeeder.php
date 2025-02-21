<?php

namespace Modules\Dining\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Dining\Models\Franchise;

class SeedFakeFranchisesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Franchise::factory()
            ->count(50)
            ->create();
    }
}
