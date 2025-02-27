<?php

namespace Modules\Dining\Database\Factories;

use App\Models\User;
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
        return [
            'restaurant_id' => Restaurant::factory(),
            'name' => $this->faker->word . ' Dish',
            'currency_id' => Currency::where('code', 'PHP')->first()->id ?? 1,
            'image' => $this->faker->imageUrl(400, 300, 'food'),
            'price' => $this->faker->randomFloat(2, 100, 1500),
            'capacity' => $this->faker->randomElement([1, 2, 4, 6, 8]),
            'description' => $this->faker->sentence,
            'quantity' => rand(1, 50),
            'created_at' => now(),
            'updated_at' => now(),
            'created_by' => User::where('userTypeID', 1)->first()->id ?? 1,
        ];
    }
}
