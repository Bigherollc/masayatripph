<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateVoucherSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('voucherSales', function (Blueprint $table) {
            $table->foreignId('customerId')->after('id')->constrained('customers');
            $table->foreignId('userId')->after('customerId')->nullable()->change();
            $table->foreignId('claimStatusId')->after('purchaseDate')->constrained('voucherClaimStatus');
            $table->date('claimedDate')->nullable()->after('claimStatusId');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('voucherSales', function (Blueprint $table) {
            //
        });
    }
}
