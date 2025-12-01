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
        // if (\DB::table('email_templates')->count() > 0) {
        //     \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        //     \DB::table('email_templates')->truncate();
        //     \DB::table('email_template_variables')->truncate();
        //     \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        // }

        // Call the variable seeder to ensure variables are populated
        $this->call(\Database\Seeders\EmailVariableSeeder::class);

        //         \DB::table('email_templates')->insert([
        //             [
        //                 'name' => 'Welcome Email!',
        //                 'template_key' => 'welcome-email',
        //                 'subject' => 'Welcome to [WebsiteName] – Your Adventure Awaits!',
        //                 'tags' => "user_name",
        //                 'content' => '<p>Welcome, <strong>[ClientName]</strong>!</p>
        // <p>We’re thrilled to have you join the <strong>[WebsiteName]</strong> community! Your next great adventure is just a click away.</p>
        // <p><strong>Here’s what you can look forward to:</strong></p>
        // <ul>
        //     <li>✅ Exclusive travel deals tailored just for you</li>
        //     <li>✅ Insider tips and guides to make your trips unforgettable</li>
        //     <li>✅ Easy booking and seamless travel planning</li>
        // </ul>
        // <p>To get started, why not explore our website?</p>
        // <p>Click below to start planning your next journey:</p>
        // <p><a href="[WebsiteURL]" style="display:inline-block; background-color:#007BFF; color:#ffffff; padding:10px 20px; text-decoration:none; border-radius:5px;">Start Exploring Now</a></p>
        // <p>Need help or have questions? Our travel experts are here for you at <a href="mailto:[SupportEmail]">[SupportEmail]</a> or <strong>[SupportPhoneNumber]</strong>.</p>
        // <p>Happy travels,</p>
        // <p><strong>The [WebsiteName] Team</strong></p>
        // <p><em>P.S. Don’t forget to follow us on <a href="[SocialMediaLinks]">social media</a> for the latest travel inspiration and updates!</em></p>
        // ',
        //                 'status' => 1,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ],
        //             [
        //                 'name' => 'Password Reset/Forgot Password',
        //                 'template_key' => 'password-reset-email',
        //                 'subject' => 'You\'ve requested a Password Reset!',
        //                 'tags' => "user_name",
        //                 'content' => '<p>Hi <strong>[ClientName]</strong>,</p>
        // <p>We received a request to reset your password for your <strong>[WebsiteName]</strong> account. If you didn’t make this request, you can ignore this email.</p>
        // <p>To reset your password, click the button below:</p>
        // <p><a href="[ResetPasswordLink]" style="display:inline-block; background-color:#007BFF; color:#ffffff; padding:10px 20px; text-decoration:none; border-radius:5px;">Reset Your Password</a></p>
        // <p>If the button doesn’t work, you can also reset your password by copying and pasting the following link into your browser:</p>
        // <p><a href="[ResetPasswordLink]">[ResetPasswordLink]</a></p>
        // <p>If you need any help, feel free to reach out to our support team at <a href="mailto:[SupportEmail]">[SupportEmail]</a>.</p>
        // <p>Stay safe,</p>
        // <p><strong>The [WebsiteName] Team</strong></p>
        // ',
        //                 'status' => 0,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ],
        //             [
        //                 'name' => 'Purchase Confirmation',
        //                 'template_key' => 'purchase-confirmation',
        //                 'tags' => "user_name",
        //                 'subject' => 'Purchase Confirmation - Digital Masaya Points from Masaya Travel and Trips!',
        //                 'content' => "<p>Dear [ClientName],</p>
        // <p>Thank you for purchasing digital points from Masaya Travel and Trips! We are thrilled to have you as part of our travel community. Below is your receipt for your recent purchase:</p>
        // <p><strong>Order Details:</strong></p>
        // <ul>
        //     <li><strong>Order Number:</strong> [TransactionNumber]</li>
        //     <li><strong>Date of Purchase:</strong> [BookingDate]</li>
        //     <li><strong>Total Amount Paid:</strong> [AmountPaid]</li>
        //     <li><strong>Payment Method:</strong> [PaymentMethod]</li>
        // </ul>
        // <p>Your digital points have been successfully credited to your Masaya Travel and Trips account. You can now use these points to book exciting travel packages, tours, and more on our website.</p>
        // <p>If you have any questions or need assistance, feel free to reach out to our customer support team at <a href='mailto:[SupportEmail]'>[SupportEmail]</a> or call us at [SupportPhoneNumber].</p>
        // <p>Thank you for choosing Masaya Travel and Trips. We look forward to helping you plan your next adventure!</p>
        // <p>Safe travels,</p>
        // <p><strong>Masaya Travel and Trips Team</strong></p>
        // <p><a href='[WebsiteURL]'>[WebsiteURL]</a></p>
        // ",
        //                 'status' => 0,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ],
        //             [
        //                 'name' => 'Hotel Confirmation',
        //                 'template_key' => 'hotel-confirmation',
        //                 'tags' => "user_name",
        //                 'subject' => 'Masaya Booking Confirmation',
        //                 'content' => "<p>Dear <strong>[ClientName]</strong>,</p>
        // <p>Thank you for choosing Masaya for your travel needs! We are pleased to confirm your booking.</p>
        // <p><strong>Here are your reservation details:</strong></p>
        // <ul>
        //     <li><strong>Booking ID:</strong> [BookingConfirmationNumber]</li>
        //     <li><strong>Hotel Name:</strong> [HotelName]</li>
        //     <li><strong>Check-in Date:</strong> [CheckInDate]</li>
        //     <li><strong>Check-out Date:</strong> [CheckOutDate]</li>
        // </ul>
        // <p>For any changes or inquiries, please contact us at <a href='mailto:[SupportEmail]'>[SupportEmail]</a> or call us at [SupportPhoneNumber].</p>
        // <p>We wish you a wonderful stay and safe travels!</p>
        // <p>Best regards,</p>
        // <p><strong>The Masaya Team</strong></p>
        // ",
        //                 'status' => 0,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ],
        //             [
        //                 'name' => 'Tour Confirmation',
        //                 'template_key' => 'tour-confirmation',
        //                 'tags' => "user_name",
        //                 'subject' => 'Masaya Booking Confirmation!',
        //                 'content' => "<p>Dear <strong>[ClientName]</strong>,</p>
        // <p>Thank you for choosing Masaya for your travel needs! We are pleased to confirm your booking.</p>
        // <p><strong>Here are your reservation details:</strong></p>
        // <ul>
        //     <li><strong>Booking ID:</strong> [BookingConfirmationNumber]</li>
        //     <li><strong>Tour Name:</strong> [TourName]</li>
        //     <li><strong>Check-in Date:</strong> [CheckInDate]</li>
        //     <li><strong>Check-out Date:</strong> [CheckOutDate]</li>
        // </ul>
        // <p>For any changes or inquiries, please contact us at <a href='mailto:[SupportEmail]'>[SupportEmail]</a> or call us at [SupportPhoneNumber].</p>
        // <p>We wish you a wonderful stay and safe travels!</p>
        // <p>Best regards,</p>
        // <p><strong>The Masaya Team</strong></p>",
        //                 'status' => 0,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ],
        //             [
        //                 'name' => 'Dining Confirmation',
        //                 'template_key' => 'dining-confirmation',
        //                 'tags' => "user_name",
        //                 'subject' => 'Masaya Booking Confirmation!',
        //                 'content' => "<p>Dear <strong>[ClientName]</strong>,</p>
        // <p>Thank you for choosing Masaya for your travel needs! We are pleased to confirm your booking.</p>
        // <p><strong>Here are your reservation details:</strong></p>
        // <ul>
        //     <li><strong>Booking ID:</strong> [BookingConfirmationNumber]</li>
        //     <li><strong>Dining Name:</strong> [RestaurantName]</li>
        //     <li><strong>Check-in Date:</strong> [CheckInDate]</li>
        //     <li><strong>Check-out Date:</strong> [CheckOutDate]</li>
        // </ul>
        // <p>For any changes or inquiries, please contact us at <a href='mailto:[SupportEmail]'>[SupportEmail]</a> or call us at [SupportPhoneNumber].</p>
        // <p>We wish you a wonderful stay and safe travels!</p>
        // <p>Best regards,</p>
        // <p><strong>The Masaya Team</strong></p>",
        //                 'status' => 0,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ],
        //             [
        //                 'name' => 'Your Booking Receipt and Invoice',
        //                 'template_key' => 'booking-receipt-invoice',
        //                 'tags' => "user_name",
        //                 'subject' => 'Your Booking Receipt and Invoice',
        //                 'content' => '<p>Dear <strong>[ClientName]</strong>,</p>
        // <p>Thank you for your recent booking with us! Attached you will find your receipt and invoice for your records. We appreciate your business and are excited to serve you.</p>
        // <p>If you have any questions or need further assistance, please do not hesitate to reach out to us.</p>
        // <p>Thank you again for choosing us!</p>
        // <p>Best regards,</p>
        // <p><strong>[WebsiteName]</strong></p>
        // <p><strong>[HotelName]</strong></p>
        // <p><em>Attachment: <strong>Receipt_Invoice.pdf</strong></em></p>',
        //                 'status' => 0,
        //                 'created_at' => now(),
        //                 'updated_at' => now(),
        //             ],
        //         ]);

        // Run the specific template seeders
        $this->call([
            HotelBookingTemplateSeeder::class,
            TourBookingTemplateSeeder::class,
            DiningVoucherTemplateSeeder::class,
        ]);
    }
}
