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
        Schema::create('email_template_variables', function (Blueprint $table) {
            $table->id();
            $table->string('email_template_id')->nullable();
            $table->string("variable_key")->nullable();
            $table->string("variable_value")->nullable();
            $table->boolean("global")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_template_variable');
    }
};
