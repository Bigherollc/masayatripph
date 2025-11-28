<?php

namespace Modules\EmailTemplates\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelBookingTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('email_templates')->updateOrInsert(
            ['template_key' => 'hotel-confirmation'],
            [
                'name' => 'Hotel Booking Confirmation',
                'subject' => 'Your Hotel Booking Confirmation - [BookingConfirmationNumber]',
                'content' => $this->getTemplateContent(),
                'status' => 1,
                'tags' => '[BookingConfirmationNumber],[FirstName],[LastName],[HotelName],[CheckInDate],[CheckOutDate],[NumberOfNights],[RoomType],[NumberOfGuests],[AmountPaid],[CurrencyCode],[PaymentMethod],[HotelConfirmationCode],[BookingDate]',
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
        <h1 style="color: #2c3e50; margin: 0;">Booking Confirmation</h1>
        <p style="font-size: 18px; color: #7f8c8d; margin: 5px 0 0;">Your reservation is confirmed!</p>
    </div>
    
    <div style="padding: 30px;">
        <p>Dear [FirstName] [LastName],</p>
        
        <p>Thank you for booking with us! We're excited to welcome you to <strong>[HotelName]</strong>.</p>
        
        <div style="background-color: #e8f4fc; padding: 20px; margin: 25px 0; border-radius: 5px; border-left: 4px solid #3498db;">
            <h3 style="margin-top: 0; color: #2c3e50;">Booking Details</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Booking Number:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[BookingConfirmationNumber]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Hotel:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[HotelName]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Check-in:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[CheckInDate]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Check-out:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[CheckOutDate]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Nights:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[NumberOfNights]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Room Type:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[RoomType]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Guests:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[NumberOfGuests]</td>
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
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;"><strong>Payment Method:</strong></td>
                    <td style="padding: 8px 0; border-bottom: 1px solid #eee;">[PaymentMethod]</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0;"><strong>Confirmation Code:</strong></td>
                    <td style="padding: 8px 0;">[HotelConfirmationCode]</td>
                </tr>
            </table>
        </div>
        
        <div style="background-color: #d4edda; padding: 15px; margin: 25px 0; border-radius: 5px; border-left: 4px solid #28a745;">
            <p style="margin: 0;"><strong>✅ Your booking is confirmed!</strong> Please present this confirmation at check-in.</p>
        </div>
        
        <p>If you have any questions or need to make changes to your reservation, please contact us at least 24 hours prior to your arrival.</p>
        
        <p>We look forward to welcoming you soon!</p>
        
        <p>Best regards,<br>
        <strong>The Hotel Team</strong></p>
    </div>
    
    <div style="background-color: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #7f8c8d;">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>© [BookingDate] Hotel Booking System. All rights reserved.</p>
    </div>
</div>
HTML;
    }
}