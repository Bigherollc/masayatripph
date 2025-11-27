<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchantTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchantTypes', function (Blueprint $table) {
            $table->id();
            $table->string('merchantType');
            $table->boolean('isForTours');
            $table->boolean('isForDining');
            $table->boolean('isForTransportation');
            $table->boolean('isForVisa');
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
        Schema::dropIfExists('merchant_types');
    }
}
