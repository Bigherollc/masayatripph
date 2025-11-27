<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuestInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('guestInformation', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transactionId')->references('id')->on('transactions');
            $table->string('firstName');
            $table->string('lastName');
            $table->string('email');
            $table->string('mobileNo');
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
        Schema::dropIfExists('guestInformation');
    }
}
