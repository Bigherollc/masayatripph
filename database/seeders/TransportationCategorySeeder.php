<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransportationCategorySeeder extends Seeder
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
                'transportationCategory' => 'Car Rental',
                'status' => 1,
            ],
        ];
        DB::table('transportationCategories')->insert($array);
    }
}
