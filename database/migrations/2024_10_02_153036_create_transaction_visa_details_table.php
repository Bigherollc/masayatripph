<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionVisaDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactionVisaDetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visaId')->constrained('visas');
            $table->string('voucherNo');
            $table->foreignId('transactionDealsId')->constrained('transactionDeals');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactionVisaDetails');
    }
}
