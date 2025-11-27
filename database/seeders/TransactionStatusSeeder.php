<?php

namespace Database\Seeders;

use App\Models\TransactionStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionStatusSeeder extends Seeder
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
                'transactionStatus' => 'Added to Cart',
            ],
            [
                'transactionStatus' => 'Checkout / Unpaid',
            ],
            [
                'transactionStatus' => 'Paid',
            ],
            [
                'transactionStatus' => 'Cancelled',
            ],
            [
                'transactionStatus' => 'Cancelled By Masaya Team',
            ],
            [
                'transactionStatus' => 'Add to Likes',
            ],
            [
                'transactionStatus' => 'Used',
            ],
            [
                'transactionStatus' => 'Masaya Point Earned',
            ],
            [
                'transactionStatus' => 'Forfeited',
            ],
            [
                'transactionStatus' => 'Confirmed',
            ],
        ];
        foreach ($array as $value) {
            TransactionStatus::updateOrCreate($value);
        }

    }
}
