<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionTransportationDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactionTransportationDetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transactionDealsId')->constrained('transactionDeals');
            $table->foreignId('transportationId')->constrained('transportations');
            $table->string('voucherNo');
            $table->integer('count');
            $table->date('consumedAt');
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
        Schema::dropIfExists('transactionTransportationDetails');
    }
}
