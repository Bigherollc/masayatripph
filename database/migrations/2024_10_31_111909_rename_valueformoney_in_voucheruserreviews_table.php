<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameValueformoneyInVoucheruserreviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('voucherUserReviews', function (Blueprint $table) {
            $table->renameColumn('valueforMoney', 'valueForMoney');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('voucherUserReviews', function (Blueprint $table) {
            //
        });
    }
}
