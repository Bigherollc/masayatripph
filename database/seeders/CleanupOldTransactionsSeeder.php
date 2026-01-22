<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\TransactionDeal;
use App\Models\TransactionDiningDetails;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionTravelPackageDetail;
use App\Models\TransactionActionHistory;
use App\Models\GuestInformation;
use Modules\Dining\Models\UserVoucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CleanupOldTransactionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactionIds = Transaction::where(function ($query) {
            $query->where('transactionNumber', 'like', 'Masaya-20%')
                ->orWhere('transactionNumber', 'like', 'MTI-20%')
                ->orWhereNull('transactionNumber')
                ->orWhere('transactionNumber', '');
        })
            ->whereHas('transactionDeal', function ($query) {
                $query->whereIn('transactionTypeId', [1, 2, 4]); // Hotel, Travel Package, Dining
            })
            ->pluck('id');

        $this->command->info("Found " . $transactionIds->count() . " transactions to delete.");

        if ($transactionIds->isEmpty()) {
            $this->command->info("No transactions found.");
            return;
        }

        DB::transaction(function () use ($transactionIds) {
            $dealIds = TransactionDeal::whereIn('transactionId', $transactionIds)->pluck('id');

            $this->command->info("Deleting details...");
            $countDining = TransactionDiningDetails::whereIn('transactionDealsId', $dealIds)->delete();
            $countHotel = TransactionHotelDetail::whereIn('transactionDealsId', $dealIds)->delete();
            $countTours = TransactionTravelPackageDetail::whereIn('transactionDealsId', $dealIds)->delete();

            $this->command->info("Deleted $countDining dining details, $countHotel hotel details, $countTours tour details.");

            $this->command->info("Deleting other dependencies...");
            $countAction = TransactionActionHistory::whereIn('transactionId', $transactionIds)->delete();
            $countGuest = GuestInformation::whereIn('transactionId', $transactionIds)->delete();

            $countVoucher = 0;
            if (class_exists('Modules\Dining\Models\UserVoucher')) {
                $countVoucher = UserVoucher::whereIn('transaction_id', $transactionIds)->delete();
            }

            $this->command->info("Deleted $countAction action histories, $countGuest guest information records, $countVoucher user vouchers.");

            $this->command->info("Deleting deals and transactions...");
            $countDeals = TransactionDeal::whereIn('transactionId', $transactionIds)->delete();
            $countTransactions = Transaction::whereIn('id', $transactionIds)->delete();

            $this->command->info("Deleted $countDeals deals and $countTransactions transactions.");
        });

        $this->command->info("Cleanup completed successfully!");
    }
}
