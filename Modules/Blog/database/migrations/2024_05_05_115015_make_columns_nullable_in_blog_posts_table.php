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
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropForeign('blog_posts_author_id_foreign');
            $table->foreignId('author_id')->nullable()->change();

            $table->string('visibility')->nullable()->change();
            $table->string('status')->nullable()->change();
            $table->text('seo_keywords')->nullable()->change();
            $table->text('seo_description')->nullable()->change();
        });
    }
};
