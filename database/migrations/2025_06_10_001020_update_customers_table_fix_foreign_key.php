<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Remove orphaned customer records before adding the constraint
        DB::table('customers')
            ->whereNotIn('userId', function ($query) {
                $query->select('id')->from('users');
            })
            ->delete();

        Schema::table('customers', function (Blueprint $table) {
            // Add the new foreign key with cascade on delete
            $table->dropForeign(['userId']);
            $table->foreign('userId')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['userId']);
        });
    }
};
