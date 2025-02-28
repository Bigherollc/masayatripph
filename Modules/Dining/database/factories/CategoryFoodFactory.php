<?php

namespace Modules\Dining\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Dining\Models\CategoryFood;

class CategoryFoodFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = CategoryFood::class;

    protected static array $usedCategories = [];

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $categories = [
            'Buffet', 'Italian', 'Asian', 'Western', 'Steakhouse',
            'Japanese', 'Chinese', 'Mexican', 'Mediterranean', 'Vegan',
            'Seafood', 'Fast Food', 'Fine Dining', 'Bistro', 'Cafe'
        ];

        // Get a unique category each time
        $availableCategories = array_diff($categories, self::$usedCategories);

        if (empty($availableCategories)) {
            self::$usedCategories = [];
            $availableCategories = $categories;
        }

        $category = fake()->randomElement($availableCategories);
        self::$usedCategories[] = $category;

        return [
            'name' => $category,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
