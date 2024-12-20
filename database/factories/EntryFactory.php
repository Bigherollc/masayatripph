<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'fullName' => $this->faker->name(),
            'mobileNumber'  => Str::random(10),
            'email' => $this->faker->unique()->safeEmail(),
            'address'  => Str::random(10),
            'dateOfPurchase' => ('2022-04-04'),
            'itemModel'  => Str::random(10),
            'mtmCode'  => Str::random(10),
            'serialNumber'  => Str::random(10),
            'storeName'  => Str::random(10),
            'validID'  => Str::random(10),
            'salesInvoice'  => Str::random(10),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
