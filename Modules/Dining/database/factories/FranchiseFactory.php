<?php

namespace Modules\Dining\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FranchiseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Dining\Models\Franchise::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'is_active' => fake()->boolean(),
            'created_at' => fake()->dateTime(),
            'updated_at' => null,
        ];
    }
}
