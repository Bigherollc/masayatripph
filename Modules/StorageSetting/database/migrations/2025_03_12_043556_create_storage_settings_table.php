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
        Schema::create('storage_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Storage service name (e.g., AWS, Google Cloud, Wasabi)
            $table->string('disk'); // Disk name (e.g., s3, gcs, wasabi)
            $table->string('driver'); // Driver name (e.g., s3, gcs, wasabi)
            $table->string('key'); // API Key or Access Key
            $table->string('secret'); // Secret Key
            $table->string('region')->nullable(); // Region (optional)
            $table->string('bucket'); // Bucket name
            $table->string('endpoint')->nullable(); // Custom endpoint (for services like Wasabi)
            $table->string('root_path')->nullable(); // Root path for local storage (e.g., storage/app/public)
            $table->boolean('active')->default(false); // Whether this storage is active
            $table->boolean('default')->default(false); // Whether this storage is default
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('storage_settings');
    }
};
