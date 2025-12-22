<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\GeneralSetting;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add Google Maps setting to general_settings
        GeneralSetting::firstOrCreate(
            ['category' => 'google_maps_setting'],
            [
                'payload' => [
                    'api_key' => '',
                    'enabled' => false,
                ]
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        GeneralSetting::where('category', 'google_maps_setting')->delete();
    }
};
