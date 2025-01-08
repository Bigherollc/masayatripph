<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserTypeSeeder extends Seeder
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
                'type' => 'Hotel Admin',
                'created_at' => Carbon::now(),
            ], [
                'type' => 'Customer',
                'created_at' => Carbon::now(),
            ],
        ];
        DB::table('userTypes')->insert($array);
    }
}
