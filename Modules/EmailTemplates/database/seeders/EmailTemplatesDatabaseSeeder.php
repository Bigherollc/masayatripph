<?php

namespace Modules\EmailTemplates\Database\Seeders;

use Illuminate\Database\Seeder;

class EmailTemplatesDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (\DB::table('email_templates')->count() > 0) {
            \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            \DB::table('email_templates')->truncate();
            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        \DB::table('email_templates')->insert([
            [
                'name' => 'Welcome Email!',
                'template_key' => 'welcome-email',
                'subject' => 'Welcome to Masaya PH',
                'content' => 'Email Content!',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Password Reset/Forgot Password',
                'template_key' => 'password-reset-email',
                'subject' => 'You\'ve requested a Password Reset!',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hotel Booking Confirmation',
                'template_key' => 'hotel-booking-confirmation-email',
                'subject' => 'Thank you for booking in out Hotel!',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Receipt for Booking a Tour',
                'template_key' => 'tour-receipt-email',
                'subject' => 'Thank you for Booking a Tour!',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Receipt for Buying Masaya Points',
                'template_key' => 'masaya-points-receipt-email',
                'subject' => 'Thank you for buying Masaya Points!',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Receipt for Buying Voucher',
                'template_key' => 'voucher-receipt-email',
                'subject' => 'Thank you for buying Voucher!',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
