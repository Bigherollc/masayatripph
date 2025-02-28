<?php

namespace Modules\Dining\Database\Factories;

use App\Models\Country;
use Modules\Dining\Models\Franchise;
use Modules\Dining\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

class RestaurantFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Restaurant::class;

    /**
     * Define the model's default state.
     */
    public function definition()
    {
        // Ensure we get the correct country ID for the Philippines
        $philippines = Country::where('code', 'PH')->first();
        $countryId = $philippines ? $philippines->id : 1;

        // List of major cities in the Philippines
        $philippineCities = [
            'Manila', 'Quezon City', 'Cebu', 'Davao', 'Makati', 'Taguig', 
            'Pasig', 'Pasay', 'Bacolod', 'Iloilo', 'Baguio', 'Cagayan de Oro'
        ];

        // Define Latitude & Longitude Bounds for the Philippines
        $latitude = $this->faker->randomFloat(6, 4.5, 21);
        $longitude = $this->faker->randomFloat(6, 116, 126);

        $images = [
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/hs8SPTsNAMaMscn5NsaNR5q78QBYBbrtCgL6FsIi.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/rFC18tz0Q1hacCppSUUXQXlrPGAMrrbyYSJWXEHA.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/p1na7UmIow8zvVsvHprBOBGPa2h95iXSaYshtmhS.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/sRRJ6AmvFguffdMw00tAAWQRXMKpOiqGu3z47q24.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
        ];

        return [
            'name' => $this->faker->company,
            'contact_person' => $this->faker->name,
            'contact_number' => $this->faker->phoneNumber,
            'contact_email' => $this->faker->unique()->safeEmail,
            'street_address' => $this->faker->streetAddress,
            'city' => $this->faker->randomElement($philippineCities),
            'country_id' => $countryId,
            'description' => $this->faker->paragraph,
            'image' => $this->faker->randomElement($images),
            'is_active' => true,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'franchise_id' => rand(1, 3),
            'created_at' => now(),
            'updated_at' => now(),
            'franchise_id' => Franchise::inRandomOrder()->first()?->id ?? 1,
        ];
    }
}
