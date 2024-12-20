<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
            ]
        ];
        DB::table('userTypes')->insert($array);
    }
}
