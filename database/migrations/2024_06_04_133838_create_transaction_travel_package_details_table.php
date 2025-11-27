<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionTravelPackageDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactionTravelPackageDetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transactionDealsId')->references('id')->on('transactionDeals');
            $table->foreignId('travelPackageId')->references('id')->on('travelPackages');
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
        Schema::dropIfExists('transactionTravelPackageDetails');
    }
}
