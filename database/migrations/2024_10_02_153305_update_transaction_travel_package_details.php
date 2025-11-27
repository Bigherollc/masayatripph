<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTransactionTravelPackageDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactionTravelPackageDetails', function (Blueprint $table) {
            $table->date('consumedAt');
            $table->string('voucherNo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactionTravelPackageDetails', function (Blueprint $table) {
            $table->dropColumn('consumedAt');
            $table->dropColumn('voucherNo');
        });
    }
}
