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
        Schema::create('masaya_points_settings', function (Blueprint $table) {
            $table->id();
            $table->float('points_value');
            $table->float('purchase_ratio');
            $table->float('signup_reward');
            $table->float('first_purchase_reward');
            $table->float('exclusive_member_reward');
            $table->float('birthday_reward');
            $table->float('referral_reward');
            $table->float('newsletter_reward');
            $table->float('review_reward');
            $table->float('sharing_reward');
            $table->float('engagement_reward');
            $table->timestamps();
        });

        \DB::table('masaya_points_settings')->insert([
            [
                'points_value' => 1.20, // Example: 1 point per dollar
                'purchase_ratio' => 1.35,
                'signup_reward' => 100,
                'first_purchase_reward' => 100,
                'exclusive_member_reward' => 100,
                'birthday_reward' => 100,
                'referral_reward' => 100,
                'review_reward' => 100,
                'newsletter_reward' => 100,
                'sharing_reward' => 100,
                'engagement_reward' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masaya_points_settings');
    }
};
