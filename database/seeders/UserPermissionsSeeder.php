<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserPermissionsSeeder extends Seeder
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
                'userTypeId' => 1,
                'userCreate' => 1,
                'userRead' => 1,
                'userUpdate' => 1,
                'userDelete' => 1,
                'hotelCreate' => 1,
                'hotelRead' => 1,
                'hotelUpdate' => 1,
                'hotelDelete' => 1,
                'transactionCreate' => 1,
                'transactionRead' => 1,
                'transactionUpdate' => 1,
                'transactionDelete' => 1,
                'travelCreate' => 1,
                'travelRead' => 1,
                'travelUpdate' => 1,
                'travelDelete' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('userPermissions')->insert($array);
    }
}
