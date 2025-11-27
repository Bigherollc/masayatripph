<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColumnsVouchers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('hotelId');
            $table->dropColumn('description');
            $table->dropColumn('originalPrice');
            $table->dropColumn('percentDiscount');
            $table->dropColumn('promoStart');
            $table->dropColumn('promoEnd');

            $table->integer('quantity')->after('categoryId');
            $table->string('city')->after('quantity');
            $table->string('country')->after('city');
            $table->date('validFrom')->after('country');
            $table->date('validUntil')->after('validFrom');
            $table->integer('noOfPax')->after('validUntil');
            $table->float('price', 15, 2)->after('noOfPax');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vouchers', function (Blueprint $table) {
            // $table->foreignId('hotelId')->constrained('hotels');
            // $table->string('description');
            // $table->float('originalPrice', 15,2);
            // $table->decimal('percentDiscount', 8, 2);
            // $table->date('promoStart');
            // $table->date('promoEnd');
            // $table->dropColumn('quantity');
            // $table->dropColumn('city');
            // $table->dropColumn('country');
            // $table->dropColumn('validFrom');
            // $table->dropColumn('validUntil');
            // $table->dropColumn('noOfPax');
            // $table->dropColumn('price', 15,2);
        });
    }
}
