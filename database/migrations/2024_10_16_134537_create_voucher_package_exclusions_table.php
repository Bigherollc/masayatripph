<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherPackageExclusionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucherPackageExclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucherExclusionId')->constrained('voucherExclusions');
            $table->foreignId('voucherId')->constrained('vouchers');
            $table->boolean('isHighlight');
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
        Schema::dropIfExists('voucherPackageExclusions');
    }
}
