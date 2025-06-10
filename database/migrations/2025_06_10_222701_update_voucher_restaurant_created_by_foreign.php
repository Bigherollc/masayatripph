<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateVoucherRestaurantCreatedByForeign extends Migration
{
    public function up()
    {
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            // Drop the old foreign key constraint
            $table->dropForeign(['created_by']);
            // Add the new foreign key constraint to employees
            $table->foreign('created_by')
                ->references('id')
                ->on('employees')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('voucher_restaurant', function (Blueprint $table) {
            // Drop the foreign key to employees
            $table->dropForeign(['created_by']);
            // Restore the foreign key to users
            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
}