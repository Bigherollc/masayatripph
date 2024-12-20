<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransactionstatusidInTransactiontravelpackagedetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactionTravelPackageDetails', function (Blueprint $table) {
            $table->foreignId('transactionStatusId')->nullable()->after('count')->constrained('transactionStatus');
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
            //
        });
    }
}
