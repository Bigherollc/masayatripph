<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VoucherClaimStatus extends Seeder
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
                'claimStatus' => 'Purchased',
            ], 
            [
                'claimStatus' => 'Delivered',
            ], 
            [
                'claimStatus' => 'Claimed',
            ]
        ];
        DB::table('voucherClaimStatus')->insert($array);
    
    }
}
