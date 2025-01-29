<?php

namespace Modules\Preference\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Preference\Models\Currency;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = [
            ['name' => 'US Dollar', 'symbol' => '$', 'code' => 'USD'],
            ['name' => 'Philippine Peso', 'symbol' => '₱', 'code' => 'PHP'],
            ['name' => 'Chinese Yuan', 'symbol' => '¥', 'code' => 'CNY'],
            ['name' => 'Hong Kong Dollar', 'symbol' => '$', 'code' => 'HKD'],
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(['code' => $currency['code']], $currency);
        }
    }
}
