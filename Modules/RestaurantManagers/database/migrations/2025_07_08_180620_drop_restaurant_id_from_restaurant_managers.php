<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tableName = 'restaurant_managers';
        $column = 'restaurant_id';
        if (Schema::hasColumn($tableName, $column)) {
            // Get foreign key constraint name
            $fk = DB::selectOne("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL", [$tableName, $column]);
            // Get index name
            $idx = DB::selectOne("SELECT INDEX_NAME FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND INDEX_NAME != 'PRIMARY'", [$tableName, $column]);
            Schema::table($tableName, function (Blueprint $table) use ($fk, $idx, $column) {
                if ($fk && isset($fk->CONSTRAINT_NAME)) {
                    $table->dropForeign($fk->CONSTRAINT_NAME);
                }
                if ($idx && isset($idx->INDEX_NAME)) {
                    $table->dropIndex($idx->INDEX_NAME);
                }
                $table->dropColumn($column);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_managers', function (Blueprint $table) {
            $table->unsignedBigInteger('restaurant_id')->nullable()->after('email');
            $table->foreign('restaurant_id')->references('id')->on('restaurant')->onDelete('cascade');
            $table->index('restaurant_id');
        });
    }
};
