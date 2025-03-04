<?php

namespace Modules\Dining\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Dining\Models\VoucherRestaurant;
use Modules\Dining\Models\Restaurant;

class VoucherRestaurantFactory extends Factory
{
    protected $model = VoucherRestaurant::class;

    public function definition()
    {
        return [
            'status' => $this->faker->boolean,
            'created_by' => User::inRandomOrder()->first()->id ?? 1,
            'unique' => $this->faker->uuid,
            'masaya_points' => $this->faker->numberBetween(10, 500),
            'quantity' => $this->faker->numberBetween(1, 100),
            'validity_from' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'validity_to' => $this->faker->dateTimeBetween('now', '+1 year'),
            'name' => $this->faker->word . ' Voucher',
            'max_amount' => $this->faker->randomFloat(2, 100, 5000),
            'min_amount' => $this->faker->randomFloat(2, 50, 1000),
            'restaurant_id' => Restaurant::factory(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
