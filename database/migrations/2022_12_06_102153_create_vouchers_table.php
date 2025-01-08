<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVouchersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotelId')->constrained('hotels');
            $table->foreignId('categoryId')->constrained('voucherCategories');
            $table->string('voucherName');
            $table->string('description');
            $table->float('originalPrice', 15, 2);
            $table->decimal('percentDiscount', 8, 2);
            $table->date('promoStart');
            $table->date('promoEnd');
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
        Schema::dropIfExists('vouchers');
    }
}
