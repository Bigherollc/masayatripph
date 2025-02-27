<?php

namespace Modules\Dining\Database\Factories;

use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\RestaurantSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class RestaurantScheduleFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = RestaurantSchedule::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'restaurant_id' => Restaurant::factory(),
            'days' => $this->faker->randomElement(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']),
            'opening_times' => $this->faker->time('H:i'),
            'closing_times' => $this->faker->time('H:i'),
            'is_24_7' => $this->faker->boolean(10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
