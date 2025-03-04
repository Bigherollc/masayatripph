<?php

namespace Modules\Dining\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Dining\Models\VoucherRestaurant;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\User;

class VoucherRestaurantFactory extends Factory
{
    protected $model = VoucherRestaurant::class;

    public function definition()
    {
        return [
            'restaurant_id' => Restaurant::inRandomOrder()->first()->id,
            'created_by' => User::inRandomOrder()->first()->id,
            'name' => $this->faker->word,
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'unique' => $this->faker->uuid,
            'masaya_points' => rand(10, 100),
            'quantity' => rand(1, 50),
            'validity_from' => now(),
            'validity_to' => now()->addMonths(6),
            'max_amount' => rand(1000, 5000),
            'min_amount' => rand(500, 1000),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
