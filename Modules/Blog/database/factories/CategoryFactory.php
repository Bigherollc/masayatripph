<?php

namespace Modules\Blog\database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Blog\Models\Category::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $numberOfWords = $this->faker->numberBetween(1, 3);

        return [
            'name' => $this->faker->words($numberOfWords, true),
            'slug' => $this->faker->slug($numberOfWords),
        ];
    }
}
