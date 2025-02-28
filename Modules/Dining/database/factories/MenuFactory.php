<?php

namespace Modules\Dining\Database\Factories;

use App\Models\User;
use Modules\Dining\Models\CategoryFood;
use Modules\Dining\Models\Menu;
use Modules\Dining\Models\Restaurant;
use Modules\Preference\Models\Currency;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = Menu::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $images = [
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/hs8SPTsNAMaMscn5NsaNR5q78QBYBbrtCgL6FsIi.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/rFC18tz0Q1hacCppSUUXQXlrPGAMrrbyYSJWXEHA.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/p1na7UmIow8zvVsvHprBOBGPa2h95iXSaYshtmhS.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/sRRJ6AmvFguffdMw00tAAWQRXMKpOiqGu3z47q24.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
        ];

        return [
            'restaurant_id' => Restaurant::inRandomOrder()->first()->id ?? Restaurant::factory(),
            'currency_id' => Currency::inRandomOrder()->first()->id ?? 1,
            'created_by' => User::inRandomOrder()->first()->id ?? User::factory(),
            'name' => fake()->sentence(2),
            'image' => $this->faker->randomElement($images),
            'price' => fake()->randomFloat(2, 100, 1500),
            'capacity' => fake()->numberBetween(1, 6),
            'description' => fake()->paragraph,
            'quantity' => fake()->numberBetween(1, 50),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Menu $menu) {
            $categories = CategoryFood::inRandomOrder()->limit(rand(1, 3))->pluck('id');
            $menu->categories()->attach($categories);
        });
    }
}
