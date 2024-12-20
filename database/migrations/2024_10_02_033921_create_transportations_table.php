<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransportationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transportations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucherId')->constrained('vouchers');
            $table->foreignId('merchantId')->constrained('merchants');
            $table->foreignId('transportationCategoryId')->constrained('transportationCategories');
            $table->string('startingPoint')->comment('Location');
            $table->string('endPoint')->comment('Location');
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
        Schema::dropIfExists('transportations');
    }
}
