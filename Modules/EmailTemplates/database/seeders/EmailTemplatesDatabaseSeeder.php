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
        \DB::table('email_templates')->insert([
            [
                'name' => 'Welcome Email!',
                'template_key' => 'welcome-email',
                'subject' => 'Welcome to Masaya PH',
                'tags' => '["[user_name]", "[date]", "[destination]"]',
                'content' => 'Email Content!',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Password Reset',
                'template_key' => 'password-reset-email',
                'subject' => 'You\'ve requested a Password Reset!',
                'tags' => '["[user_name]", "[date]", "[password_reset_link]"]',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Forgot Password',
                'template_key' => 'forgot-password-email',
                'subject' => 'You\'ve requested a Password Reset via Forgot Password!',
                'tags' => '["[user_name]", "[date]", "[password_reset_link]"]',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hotel Booking Confirmation',
                'template_key' => 'hotel-booking-confirmation-email',
                'subject' => 'Thank you for booking in out Hotel!',
                'tags' => '["[user_name]", "[hotel_name]", "[date]", "[hotel_location]"]',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Receipt for Booking a Tour',
                'template_key' => 'tour-receipt-email',
                'subject' => 'Thank you for Booking a Tour!',
                'tags' => '["[user_name]", "[date]", "[tour_name]", "[price]"]',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Receipt for Buying Masaya Points',
                'template_key' => 'masaya-points-receipt-email',
                'subject' => 'Thank you for buying Masaya Points!',
                'tags' => '["[user_name]", "[date]", "[masaya_points]", "[price]"]',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Receipt for Buying Voucher',
                'template_key' => 'voucher-receipt-email',
                'subject' => 'Thank you for buying Voucher!',
                'tags' => '["[user_name]", "[date]", "[voucher]", "[price]"]',
                'content' => 'Email Content!',
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
