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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->dateTime('expire_at');
            $table->enum('type', ['fixed', 'percentage']);
            $table->decimal('value', 10, 2);
            $table->decimal('min_amount', 10, 2)->nullable();
            $table->decimal('max_amount', 10, 2)->nullable();
            $table->integer('usage_limit')->nullable();
            $table->string('category_id');
            $table->enum('status', ['active', 'inactive']);
            $table->string('button_label', 255)->nullable();
            $table->string('button_link', 255)->nullable();
            $table->text('description');
            $table->json('products')->nullable();
            $table->string('image')->nullable();
            $table->string('image_url')->nullable();
            $table->string('coupon_code');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
