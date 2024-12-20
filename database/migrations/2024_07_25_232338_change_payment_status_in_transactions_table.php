<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePaymentStatusInTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('paymentStatus');
            $table->foreignId('transactionStatusId')->nullable()->after('paymentReferenceNo')->references('id')->on('transactionStatus');
            $table->string('paymentReferenceNo')->nullable()->change();
            $table->string('transactionNumber')->nullable()->change();
            $table->date('orderDate')->nullable()->change();
            $table->date('addedToCart')->nullable()->after('orderDate');
            $table->date('cancelledDate')->nullable()->after('addedToCart');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            //
        });
    }
}
