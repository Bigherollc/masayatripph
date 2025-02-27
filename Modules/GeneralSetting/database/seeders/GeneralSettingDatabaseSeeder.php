<?php

namespace Modules\GeneralSetting\Database\Seeders;

use App\Models\GeneralSetting;
use Illuminate\Database\Seeder;

class GeneralSettingDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GeneralSetting::insert([
            [
                'category' => 'site_settings',
                'payload' => json_encode([
                    'site_name' => 'Masaya Travel PH',
                    'tagline' => 'Masaya Trip',
                    'meta_tags' => 'Tour, Trip, Travel, PH Travel',
                    'meta_description' => 'Plan your dream vacation with Masaya Trip! Compare hotel deals, and explore destinations effortlessly. Book your next adventure today!',
                    'favicon' => null,
                    'header_dark_logo' => null,
                    'header_light_logo' => null,
                    'footer_dark_logo' => null,
                    'footer_light_logo' => null,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
