<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchantPoliciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchantPolicies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchantId')->constrained('merchants');
            $table->integer('daysToCancel');
            $table->boolean('isWithCancellationFee');
            $table->float('cancellationFee', 15, 2);
            $table->boolean('isRefundable');
            $table->float('refund', 15, 2);
            $table->string('policy');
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
        Schema::dropIfExists('merchant_policies');
    }
}
