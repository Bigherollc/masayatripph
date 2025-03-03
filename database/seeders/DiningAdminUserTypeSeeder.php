<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiningAdminUserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $typeExists = DB::table('userTypes')->where('type', 'Dining Admin')->exists();
        $idExists = DB::table('userTypes')->where('id', 4)->exists();

        if ($typeExists) {
            $this->command->info('Dining Admin user type already exists.');
            return;
        }

        if ($idExists) {
            $this->command->info('ID 4 is already taken.');
            return;
        }

        $array = [
            [
                'id' => 4,
                'type' => 'Dining Admin',
                'created_at' => Carbon::now(),
            ]
        ];
        
        $save = DB::table('userTypes')->insert($array);
        if ($save) {
            $this->command->info('Dining Admin user type seeded successfully.');

            $userPermissionArray = [
                [
                    'userTypeId' => 4,
                    'diningCreate' => 1,
                    'diningRead' => 1,
                    'diningUpdate' => 1,
                    'diningDelete' => 1,
                    'voucherRead' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ],
            ];

            DB::table('userPermissions')->insert($userPermissionArray);
            $this->command->info('Dining Admin user permissions seeded successfully.');
        } else {
            $this->command->info('Failed to seed Dining Admin user type.');
        }
    }
}