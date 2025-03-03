<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
    */
    //     public function up(): void
    //     {
    //         Schema::table('menu', function (Blueprint $table) {
    // //            $table->dropForeign(['menu_category_food_id']);
    //             if(Schema::hasColumn('menu', 'menu_category_food_id')) {
    //                 $table->dropForeign(['menu_category_food_id']);
    //                 $table->dropColumn('menu_category_food_id');
    //             }
    //         });
    //     }
    //     /**
    //      * Reverse the migrations.
    //      */
    //     public function down(): void
    //     {
    //         Schema::table('menu', function (Blueprint $table) {
    // //            $table->foreign('menu_category_food_id')->references('id')->on('menu_category_food')->onDelete('cascade');
    //             $table->dropConstrainedForeignId('menu_category_food_id');
    //         });
    //     }
};
