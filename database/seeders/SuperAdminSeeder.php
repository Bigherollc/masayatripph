<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'firstName' => 'One Over Zero',
            'lastName' => 'Admin',
            'mobileNumber' => '09123456789',
            'email' => 'admin4@sample.com',
            'password' => bcrypt('password'),
            'userTypeId' => 1,
            'created_at' => Carbon::now(),
        ]);


    }
}
