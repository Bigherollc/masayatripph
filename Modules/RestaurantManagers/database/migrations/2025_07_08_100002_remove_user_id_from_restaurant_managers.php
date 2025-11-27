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
        // Check if the user_id column exists before proceeding
        if (!Schema::hasColumn('restaurant_managers', 'user_id')) {
            return;
        }

        // Get foreign keys for the table
        $foreignKeys = $this->getForeignKeys('restaurant_managers');
        
        Schema::table('restaurant_managers', function (Blueprint $table) use ($foreignKeys) {
            // Drop foreign key constraints first (if they exist)
            foreach ($foreignKeys as $fk) {
                if ($fk->COLUMN_NAME === 'user_id') {
                    $table->dropForeign($fk->CONSTRAINT_NAME);
                }
            }
        });

        // Get indexes for the table
        $indexes = $this->getIndexes('restaurant_managers');
        
        Schema::table('restaurant_managers', function (Blueprint $table) use ($indexes) {
            // Drop unique constraints and indexes that involve user_id
            foreach ($indexes as $index) {
                if (strpos($index->COLUMN_NAME, 'user_id') !== false) {
                    if ($index->NON_UNIQUE == 0) {
                        // It's a unique constraint
                        $table->dropUnique($index->INDEX_NAME);
                    } else {
                        // It's a regular index
                        $table->dropIndex($index->INDEX_NAME);
                    }
                }
            }
            
            // Finally drop the user_id column
            $table->dropColumn('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_managers', function (Blueprint $table) {
            // Add back user_id column
            $table->unsignedBigInteger('user_id')->after('id');
            
            // Restore foreign key and constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['user_id', 'restaurant_id']);
            $table->index(['user_id', 'is_primary']);
        });
    }

    /**
     * Get foreign keys for a table
     */
    private function getForeignKeys($tableName)
    {
        return DB::select("
            SELECT 
                CONSTRAINT_NAME, 
                COLUMN_NAME, 
                REFERENCED_TABLE_NAME, 
                REFERENCED_COLUMN_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ? 
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ", [$tableName]);
    }

    /**
     * Get indexes for a table
     */
    private function getIndexes($tableName)
    {
        return DB::select("
            SELECT 
                INDEX_NAME, 
                COLUMN_NAME, 
                NON_UNIQUE 
            FROM information_schema.STATISTICS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = ? 
            AND INDEX_NAME != 'PRIMARY'
        ", [$tableName]);
    }
};
