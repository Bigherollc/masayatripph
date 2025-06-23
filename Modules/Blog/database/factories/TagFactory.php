<?php

namespace Modules\Blog\database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Blog\Models\Tag::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $numberOfWords = $this->faker->numberBetween(1, 2);

        return [
            'name' => $this->faker->words($numberOfWords, true),
            'slug' => $this->faker->slug($numberOfWords),
        ];
    }
}
