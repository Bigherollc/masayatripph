<?php

namespace Modules\Blog\database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Blog\Enums\PostStatus;
use Modules\Blog\Enums\PostVisibility;

class PostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = \Modules\Blog\Models\Post::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(PostStatus::cases());

        return [
            'author_id' => $this->faker->numberBetween(1, 3), // there's no user factory in the User module yet
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->slug(),
            'body' => $this->faker->paragraph(),
            'featured_image_path' => $this->faker->imageUrl,
            'visibility' => $this->faker->randomElement(PostVisibility::cases()),
            'status' => $status,
            'publish_at' => $status === PostStatus::PUBLISHED ? $this->faker->dateTime() : null,
            'archived_at' => $status === PostStatus::ARCHIVED ? $this->faker->dateTime() : null,
            'views' => $this->faker->numberBetween(1, 100),
        ];
    }
}
