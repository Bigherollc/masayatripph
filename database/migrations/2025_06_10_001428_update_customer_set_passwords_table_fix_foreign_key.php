<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('customerSetPasswords', function (Blueprint $table) {
            // Drop the existing foreign key
            $table->dropForeign(['userId']);
            // Add the new foreign key with cascade on delete
            $table->foreign('userId')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('customerSetPasswords', function (Blueprint $table) {
            $table->dropForeign(['userId']);
            $table->foreign('userId')
                ->references('id')->on('users');
        });
    }
};
