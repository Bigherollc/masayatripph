<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherPackageInclusionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucherPackageInclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucherInclusionId')->constrained('voucherInclusions');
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
        Schema::dropIfExists('voucher_package_inclusions');
    }
}
