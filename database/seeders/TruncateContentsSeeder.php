<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Content;
use App\Models\ContentTranslation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class TruncateContentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Schema::disableForeignKeyConstraints();

        // DB::table('contents_translations')->truncate();
        // DB::table('contents')->truncate();

        // Schema::enableForeignKeyConstraints();
    }
}
