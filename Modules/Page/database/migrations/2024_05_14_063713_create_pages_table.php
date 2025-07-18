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
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->text('keywords')->nullable();
            $table->text('slug')->nullable();
            $table->text('meta_description')->nullable();
            $table->longText('body')->nullable();
            $table->string('status')->nullable();
            $table->string('visibility')->nullable();
            $table->foreignId('parent')->nullable();
            $table->foreignId('author_id')->nullable();
            $table->bigInteger('template')->nullable();
            $table->bigInteger('featured_image')->nullable();
            $table->dateTime('publish_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
