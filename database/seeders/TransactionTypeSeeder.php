<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionTypeSeeder extends Seeder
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
                'transactionType' => 'Hotel'
            ],
            [
                'transactionType' => 'Travel Package'
            ],
            [
                'transactionType' => 'Transportation'
            ],
            [
                'transactionType' => 'Dining'
            ],
            [
                'transactionType' => 'Visa'
            ],
        ];
        
        DB::table('transactionTypes')->insert($array);
    }
}
