<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('general_settings', 'footer_custom_css')) {
                $table->text('footer_custom_css')->nullable()->after('payload'); // Replace 'some_existing_column' with the actual column name
            }
            if (!Schema::hasColumn('general_settings', 'footer_custom_js')) {
                $table->text('footer_custom_js')->nullable()->after('footer_custom_css');
            }
            if (!Schema::hasColumn('general_settings', 'footer_custom_html')) {
                $table->text('footer_custom_html')->nullable()->after('footer_custom_js');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            if (Schema::hasColumn('general_settings', 'footer_custom_css')) {
                $table->dropColumn('footer_custom_css');
            }
            if (Schema::hasColumn('general_settings', 'footer_custom_js')) {
                $table->dropColumn('footer_custom_js');
            }
            if (Schema::hasColumn('general_settings', 'footer_custom_html')) {
                $table->dropColumn('footer_custom_html');
            }
        });
    }
};
