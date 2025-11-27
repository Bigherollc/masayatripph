<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionHotelDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactionHotelDetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transactionDealsId')->references('id')->on('transactionDeals');
            $table->foreignId('roomId')->references('id')->on('rooms');
            $table->integer('count');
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
        Schema::dropIfExists('transactionHotelDetails');
    }
}
