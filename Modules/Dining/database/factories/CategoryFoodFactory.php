<?php

namespace Modules\Dining\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFoodFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Dining\Models\CategoryFood::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
        ];
    }
}
