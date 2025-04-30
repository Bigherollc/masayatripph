<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SoftDeleteHotelsUsersTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:soft-delete-hotels-users-table {action : delete or restore}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Soft delete or restore records in hotels and users tables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        if (!in_array($action, ['delete', 'restore'])) {
            $this->error("Invalid action. Use 'delete' or 'restore'.");
            return 1;
        }

        if ($action === 'delete') {
            DB::table('hotels')->update(['deleted_at' => Carbon::now()]);

            DB::table('users')
                ->whereNotIn('email', [
                    'jackson122914@gmail.com',
                    'masayatripph@gmail.com'
                ])
                ->update(['deleted_at' => Carbon::now()]);

            $this->info('Records soft deleted successfully.');
        }

        if ($action === 'restore') {
            DB::table('hotels')->update(['deleted_at' => null]);

            DB::table('users')->update(['deleted_at' => null]);

            $this->info('Records restored (soft delete removed) successfully.');
        }

        return 0;
    }
}
