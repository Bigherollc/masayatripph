<?php

namespace Modules\EmailTemplates\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class DiningVoucherTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EmailTemplate::updateOrCreate(
            ['template_key' => 'dining-voucher'],
            [
                'name' => 'Dining Voucher Confirmation',
                'subject' => 'Your [RestaurantName] Voucher - [VoucherID]',
                'content' => $this->getTemplateContent(),
                'status' => 1,
                'tags' => '[RestaurantName],[VoucherID],[FirstName],[LastName],[TransactionID],[AmountPaid],[PaymentMethod],[QrCode],[SpecialRequests],[SupportEmail],[SupportPhoneNumber]',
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
    <p>Dear [FirstName] [LastName],</p>
    
    <p>Thank you for your purchase!</p>
    
    <p>Here is your <strong>[RestaurantName]</strong> voucher.</p>
    
    <div style="background-color: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 5px;">
        <h3 style="margin-top: 0; color: #2c3e50;">Voucher Details</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0;"><strong>Voucher Code:</strong></td>
                <td style="padding: 8px 0;">[VoucherID]</td>
            </tr>
            <tr>
                <td style="padding: 8px 0;"><strong>Restaurant:</strong></td>
                <td style="padding: 8px 0;">[RestaurantName]</td>
            </tr>
            <tr>
                <td style="padding: 8px 0;"><strong>Amount Paid:</strong></td>
                <td style="padding: 8px 0;">[Currency] [AmountPaid]</td>
            </tr>
            <tr>
                <td style="padding: 8px 0;"><strong>Payment Method:</strong></td>
                <td style="padding: 8px 0;">[PaymentMethod]</td>
            </tr>
            <tr>
                <td style="padding: 8px 0;"><strong>Transaction Number:</strong></td>
                <td style="padding: 8px 0;">[TransactionID]</td>
            </tr>
        </table>
    </div>
    
    <div style="text-align: center; margin: 30px 0;">
        <p><strong>Please present this QR code at the restaurant:</strong></p>
        <img src="[QrCode]" alt="QR Code" style="max-width: 300px; height: auto;" />
    </div>
    
    <div style="background-color: #fff3cd; padding: 15px; margin: 20px 0; border-left: 4px solid #ffc107; border-radius: 3px;">
        <p style="margin: 0;"><strong>Important:</strong> Please show this voucher to the restaurant staff upon arrival.</p>
    </div>
    
    <p>For any changes or inquiries, please contact us at <a href="mailto:[SupportEmail]">[SupportEmail]</a> or call us at [SupportPhoneNumber].</p>
    
    <p>Enjoy your meal! 🍽️</p>
    
    <p>Best regards,<br>
    <strong>The Masaya Team</strong></p>
</div>
HTML;
    }
}
