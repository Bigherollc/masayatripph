<?php

namespace Modules\Dining\Database\Factories;

use App\Models\User;
use Modules\Dining\Models\UserVoucher;
use Modules\Dining\Models\VoucherRestaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserVoucherFactory extends Factory
{
    protected $model = UserVoucher::class;

    public function definition()
    {
        return [
            'voucher_restaurant_id' => VoucherRestaurant::inRandomOrder()->first()->id ?? 1,
            'unique_identifier' => $this->faker->regexify('[A-Za-z0-9]{12}'),
            'user_id' => User::inRandomOrder()->first()->id ?? 1,
            'is_redeem' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
