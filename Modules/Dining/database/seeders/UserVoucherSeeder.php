<?php

namespace Modules\Dining\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Dining\Models\UserVoucher;

class UserVoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserVoucher::factory()
            ->count(100)
            ->create();
    }
}
