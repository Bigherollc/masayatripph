<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Membership\Models\MembershipPlan;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable();
        });

        // $plans = MembershipPlan::all();
        // foreach ($plans as $plan) {
        //     $plan->slug = \Illuminate\Support\Str::slug($plan->name);
        //     $plan->save();
        // }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('membership_plans', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
