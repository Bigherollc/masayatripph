<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionDiningDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactionDiningDetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transactionDealsId')->constrained('transactionDeals');
            $table->foreignId('diningId')->constrained('dinings');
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
        Schema::dropIfExists('transactionDiningDetails');
    }
}
