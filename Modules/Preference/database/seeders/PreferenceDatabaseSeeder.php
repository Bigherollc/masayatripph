<?php

namespace Modules\Preference\Database\Seeders;

use Illuminate\Database\Seeder;

class PreferenceDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
        ]);
    }
}
