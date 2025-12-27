<?php

namespace App\Services;

use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class GoogleMapsService
{
    protected ?string $apiKey;
    protected bool $enabled;

    public function __construct()
    {
        $this->loadSettings();
    }

    /**
     * Load Google Maps settings from database
     */
    protected function loadSettings(): void
    {
        $settings = Cache::remember('google_maps_settings', 3600, function () {
            return GeneralSetting::where('category', 'google_maps_setting')->first();
        });

        $payload = $settings?->payload ?? [];
        $this->apiKey = $payload['api_key'] ?? env('GOOGLE_MAPS_API_KEY');
        $this->enabled = $payload['enabled'] ?? false;
    }

    /**
     * Get the API key
     */
    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    /**
     * Check if Google Maps is enabled
     */
    public function isEnabled(): bool
    {
        return $this->enabled && !empty($this->apiKey);
    }

    /**
     * Calculate distance and duration between two points using Distance Matrix API
     */
    public function getDistanceMatrix(
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng
    ): ?array {
        if (!$this->isEnabled()) {
            // Return estimated values using Haversine formula
            $distance = $this->calculateHaversineDistance($originLat, $originLng, $destLat, $destLng);
            return [
                'distance_km' => round($distance, 2),
                'distance_text' => round($distance, 1) . ' km',
                'duration_minutes' => round($distance * 2), // Rough estimate: 2 min per km
                'duration_text' => round($distance * 2) . ' mins',
                'estimated' => true,
            ];
        }

        try {
            $response = Http::get('https://maps.googleapis.com/maps/api/distancematrix/json', [
                'origins' => "{$originLat},{$originLng}",
                'destinations' => "{$destLat},{$destLng}",
                'key' => $this->apiKey,
                'units' => 'metric',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['status'] === 'OK' && isset($data['rows'][0]['elements'][0])) {
                    $element = $data['rows'][0]['elements'][0];
                    
                    if ($element['status'] === 'OK') {
                        return [
                            'distance_km' => round($element['distance']['value'] / 1000, 2),
                            'distance_text' => $element['distance']['text'],
                            'duration_minutes' => round($element['duration']['value'] / 60),
                            'duration_text' => $element['duration']['text'],
                            'estimated' => false,
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Google Maps Distance Matrix API error: ' . $e->getMessage());
        }

        // Fallback to Haversine
        $distance = $this->calculateHaversineDistance($originLat, $originLng, $destLat, $destLng);
        return [
            'distance_km' => round($distance, 2),
            'distance_text' => round($distance, 1) . ' km',
            'duration_minutes' => round($distance * 2),
            'duration_text' => round($distance * 2) . ' mins',
            'estimated' => true,
        ];
    }

    /**
     * Geocode an address to get coordinates
     */
    public function geocode(string $address): ?array
    {
        if (!$this->isEnabled()) {
            return null;
        }

        try {
            $response = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
                'address' => $address,
                'key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['status'] === 'OK' && !empty($data['results'])) {
                    $location = $data['results'][0]['geometry']['location'];
                    return [
                        'latitude' => $location['lat'],
                        'longitude' => $location['lng'],
                        'formatted_address' => $data['results'][0]['formatted_address'],
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::error('Google Maps Geocoding API error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Reverse geocode coordinates to get address
     */
    public function reverseGeocode(float $lat, float $lng): ?string
    {
        if (!$this->isEnabled()) {
            return null;
        }

        try {
            $response = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
                'latlng' => "{$lat},{$lng}",
                'key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['status'] === 'OK' && !empty($data['results'])) {
                    return $data['results'][0]['formatted_address'];
                }
            }
        } catch (\Exception $e) {
            Log::error('Google Maps Reverse Geocoding API error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Calculate distance using Haversine formula (straight-line distance)
     */
    public function calculateHaversineDistance(
        float $lat1,
        float $lng1,
        float $lat2,
        float $lng2
    ): float {
        $earthRadius = 6371; // Earth's radius in km

        $latDiff = deg2rad($lat2 - $lat1);
        $lngDiff = deg2rad($lng2 - $lng1);

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lngDiff / 2) * sin($lngDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Clear the settings cache
     */
    public static function clearCache(): void
    {
        Cache::forget('google_maps_settings');
    }
}
