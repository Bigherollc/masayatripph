<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserTypeSeeder::class,
            TransactionTypeSeeder::class,
            VoucherClaimStatus::class,
            CountrySeeder::class,
            UserPermissionsSeeder::class,
            TransactionStatusSeeder::class,
            FacilityCategorySeeder::class,
            FacilitySeeder::class,
            VoucherCategory::class,
            TransportationCategorySeeder::class,
        ]);
    }
}
