<?php

namespace Modules\EmailTemplates\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TourBookingTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('email_templates')->updateOrInsert(
            ['template_key' => 'tour-confirmation'],
            [
                'name' => 'Tour Booking Confirmation',
                'subject' => 'Your Tour Booking Confirmation - [BookingConfirmationNumber]',
                'content' => $this->getTemplateContent(),
                'status' => 1,
                'tags' => '[BookingConfirmationNumber],[FirstName],[LastName],[TourName],[TourDate],[AmountPaid],[CurrencyCode],[PaymentMethod],[BookingDate]',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Get the email template HTML content
     */
    private function getTemplateContent(): string
    {
        return <<<'HTML'
<div style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="background-color: #f8f9fa; padding: 20px; text-align: center;">
        <h1 style="color: #2c3e50; margin: 0;">Tour Confirmation</h1>
        <p style="font-size: 18px; color: #7f8c8d; margin: 5px 0 0;">Your adventure awaits!</p>
    </div>
    
    <div style="padding: 30px;">
        <p>Dear [FirstName] [LastName],</p>
        
        <p>Thank you for booking with us! We're excited to have you join us for <strong>[TourName]</strong>.</p>
        
        <div style="background-color: #e8f4fc; padding: 20px; margin: 25px 0; border-radius: 5px; border-left: 4px solid #3498db;">
            <h3 style="margin-top: 0; color: #2c3e50;">Tour Details</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Booking Number:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[BookingConfirmationNumber]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Tour Name:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[TourName]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Tour Date:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[TourDate]</td>
                </tr>
            </table>
        </div>
        
        <div style="background-color: #fff3cd; padding: 20px; margin: 25px 0; border-radius: 5px; border-left: 4px solid #ffc107;">
            <h3 style="margin-top: 0; color: #2c3e50;">Payment Information</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Amount Paid:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[CurrencyCode] [AmountPaid]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Payment Method:</strong></td>
                    <td style="padding: 8px 0;">[PaymentMethod]</td>
                </tr>
            </table>
        </div>
        
        <div style="background-color: #d4edda; padding: 15px; margin: 25px 0; border-radius: 5px; border-left: 4px solid #28a745;">
            <p style="margin: 0;"><strong>✅ Your tour booking is confirmed!</strong> Please bring this confirmation with you on the day of your tour.</p>
        </div>
        
        <p>Please arrive at the designated meeting point at least 15 minutes before the scheduled start time. If you have any questions or need to make changes to your booking, please contact us as soon as possible.</p>
        
        <p>We look forward to showing you an amazing experience!</p>
        
        <p>Best regards,<br>
        <strong>The Tour Team</strong></p>
    </div>
    
    <div style="background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #7f8c8d;">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>© [BookingDate] Tour Booking System. All rights reserved.</p>
    </div>
</div>
HTML;
    }
}