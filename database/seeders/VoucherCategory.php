<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherCategory extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $array = [
            [
                'category' => 'Dining',
                'description' => 'Dining',
                'status' => 1,
            ],
            [
                'category' => 'Tours',
                'description' => 'Tours',
                'status' => 1,
            ],
            [
                'category' => 'Transportation',
                'description' => 'Transportation',
                'status' => 1,
            ],
            [
                'category' => 'Visa',
                'description' => 'Visa',
                'status' => 1,
            ],
        ];
        DB::table('voucherCategories')->insert($array);
    }
}
