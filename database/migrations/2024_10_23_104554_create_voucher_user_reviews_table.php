<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherUserReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucherUserReviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucherId')->constrained('vouchers');
            $table->foreignId('userId')->constrained('users');
            $table->integer('service');
            $table->integer('facility');
            $table->integer('valueforMoney');
            $table->integer('safetyMeasures');
            $table->string('review');
            $table->boolean('status');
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
        Schema::dropIfExists('voucherUserReviews');
    }
}
