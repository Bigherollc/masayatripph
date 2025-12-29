<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TravelPackage;
use Illuminate\Support\Facades\Http;

class UpdateTourLocationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🔍 Updating tour city & country from coordinates...');

        TravelPackage::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->with('voucher')
            ->chunk(50, function ($packages) {

                foreach ($packages as $package) {

                    if (!$package->voucher) {
                        continue;
                    }

                    // Skip ONLY if both values already exist
                    if (
                        !empty($package->voucher->city) &&
                        !empty($package->voucher->country)
                    ) {
                        continue;
                    }

                    $this->command->line(
                        "📍 Processing Package ID {$package->id} ({$package->latitude}, {$package->longitude})"
                    );

                    $location = $this->getGeoData(
                        $package->latitude,
                        $package->longitude
                    );

                    if (!$location) {
                        $this->command->error("❌ Failed for Package ID {$package->id}");
                        continue;
                    }

                    $package->voucher->update([
                        'city'    => $location['city'] ?: $package->voucher->city,
                        'country' => $location['country'] ?: $package->voucher->country,
                    ]);

                    $this->command->info(
                        "✅ Updated: {$location['city']} / {$location['country']}"
                    );

                    // Prevent hitting Google API limits
                    usleep(150000); // 0.15 sec
                }
            });

        $this->command->info('🎉 Tour location update completed.');
    }

    /**
     * Reverse geocode latitude & longitude
     */
    private function getGeoData(float $lat, float $lng): ?array
    {
        $apiKey = env('GOOGLE_MAPS_API_KEY');

        if (!$apiKey) {
            $this->command->error('❌ GOOGLE_MAPS_API_KEY missing in .env');
            return null;
        }

        $response = Http::get(
            'https://maps.googleapis.com/maps/api/geocode/json',
            [
                'latlng' => "{$lat},{$lng}",
                'key'    => $apiKey,
            ]
        );

        if (!$response->successful()) {
            return null;
        }

        $results = $response->json('results');

        if (empty($results[0]['address_components'])) {
            return null;
        }

        $components = $results[0]['address_components'];

        $city = '';
        $country = '';

        foreach ($components as $component) {

            // City priority order (VERY IMPORTANT)
            if (in_array('locality', $component['types'])) {
                $city = $component['long_name'];
            }

            if (empty($city) && in_array('postal_town', $component['types'])) {
                $city = $component['long_name'];
            }

            if (empty($city) && in_array('sublocality', $component['types'])) {
                $city = $component['long_name'];
            }

            if (empty($city) && in_array('administrative_area_level_2', $component['types'])) {
                $city = $component['long_name'];
            }

            if (in_array('country', $component['types'])) {
                $country = $component['long_name'];
            }
        }

        return [
            'city'    => $city ?: null,
            'country' => $country ?: null,
        ];
    }
}
