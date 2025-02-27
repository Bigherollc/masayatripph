<?php

namespace Modules\Dining\Database\Factories;

use App\Models\Country;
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
        return [
            'name' => $this->faker->company,
            'contact_person' => $this->faker->name,
            'contact_number' => $this->faker->phoneNumber,
            'contact_email' => $this->faker->unique()->safeEmail,
            'street_address' => $this->faker->streetAddress,
            'city' => $this->faker->city,
            'country_id' => Country::where('code', 'PH')->first()->id ?? 1,
            'description' => $this->faker->paragraph,
            'image' => $this->faker->imageUrl(600, 400, 'restaurant'),
            'is_active' => true,
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'franchise_id' => rand(1, 3),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
