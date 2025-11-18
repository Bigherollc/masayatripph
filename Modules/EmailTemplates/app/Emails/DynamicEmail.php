<?php
namespace Modules\EmailTemplates\Emails;

use App\Models\EmailTemplate;
use App\Models\EmailTemplateVariable;
use App\Models\GeneralSetting;
use App\Services\StorageService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DynamicEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $template_key, $data, $user;
    /**
     * Create a new message instance.
     */
    public function __construct($template_key, $data, $user)
    {
        $this->template_key = $template_key;
        $this->data         = $data;
        $this->user         = $user;
    }

    public static function replaceTags($content, $data, $tags)
    {
        // Predefined tag mappings
        $predefinedTags = [
            // Existing mappings
            '[Reset Password Link]'   => 'reset_password_link',
            '[Voucher ID]'            => 'transactionNumber',
            '[Payment Reference No.]' => 'paymentReferenceNo',
            '[Unit Price]'            => 'unitPrice',
            '[Total Price]'           => 'totalPrice',
            '[Currency]'              => 'currency',
            '[Amount Paid]'           => 'amountPaid',
            '[Payment Method]'        => 'paymentMethod',
            '[Receipt]'               => 'receipt',
            
            // User & Account Variables
            '[UserMemberID]'          => 'user_member_id',
            '[FirstName]'             => 'first_name',
            '[LastName]'              => 'last_name',
            '[MemberStatus]'          => 'member_status',
            '[AccountCreationDate]'   => 'account_creation_date',
            
            // Transaction Variables
            '[TransactionID]'         => 'transaction_id',
            '[TransactionNumber]'     => 'transaction_number',
            '[BookingConfirmationNumber]' => 'booking_confirmation_number',
            '[BookingDate]'           => 'booking_date',
            '[TotalAmountPaid]'       => 'total_amount_paid',
            '[CurrencyCode]'          => 'currency_code',
            '[CancellationPolicyURL]' => 'cancellation_policy_url',
            
            // Hotel Variables
            '[HotelName]'             => 'hotel_name',
            '[HotelAddress]'          => 'hotel_address',
            '[CheckInDate]'           => 'check_in_date',
            '[CheckOutDate]'          => 'check_out_date',
            '[NumberOfNights]'        => 'number_of_nights',
            '[RoomType]'              => 'room_type',
            '[NumberOfGuests]'        => 'number_of_guests',
            '[HotelConfirmationCode]' => 'hotel_confirmation_code',
            
            // Tour Variables
            '[TourName]'              => 'tour_name',
            '[TourDate]'              => 'tour_date',
            '[TourTime]'              => 'tour_time',
            '[MeetingPoint]'          => 'meeting_point',
            '[TourOperatorContact]'   => 'tour_operator_contact',
            
            // Dining Variables
            '[RestaurantName]'        => 'restaurant_name',
            '[ReservationDate]'       => 'reservation_date',
            '[ReservationTime]'       => 'reservation_time',
            '[PartySize]'             => 'party_size',
            '[SpecialRequests]'       => 'special_requests',
            '[QrCode]'                => 'qr_code',
            '[VoucherID]'             => 'voucher_id',
            
            // Community Variables
            '[Community Blog Tittle]' => 'community_blog_title',
            '[Community Date entered]' => 'community_date_entered',
        ];

        foreach ($tags as $tag => $defaultValue) {
            // Check if the tag is predefined and if data has the corresponding value
            if (isset($predefinedTags[$tag]) && isset($data[$predefinedTags[$tag]])) {
                $value = $data[$predefinedTags[$tag]]; // Use the value from $data
            } else {
                $value = $defaultValue; // Use the value from $tags
            }

            // Replace the tag in content
            $content = str_replace($tag, $value, $content);
        }

        return $content;
    }

    /**
     * Build the message.
     */
    public function build(): ?self
    {
        try {
            $emailTemplatesTags = EmailTemplateVariable::where('global', true)
                ->pluck('variable_value', 'variable_key')
                ->toArray();

            $emailTemplatesTags['[Client Name]'] = $this->user->firstName;

            $template      = EmailTemplate::where("template_key", $this->template_key)->first();
            $footerSetting = GeneralSetting::where('category', 'footer_setting')->first();
            $siteSetting   = GeneralSetting::where('category', 'site_settings')->first();

            $fbLink        = "https://www.facebook.com/";
            $instagramLink = "https://www.instagram.com/";
            $linkedinLink  = "https://www.linkedin.com/";
            $credits       = "&copy; " . date('Y') . " Masaya Trip PH. All Rights Reserved.";
            $companyLogo   = "";
            $companyName   = "Masaya Trip PH";

            if ($siteSetting && $siteSetting->payload['header_light_logo'] !== null) {
                $companyLogo = StorageService::getTemporaryUrl($siteSetting->payload['header_light_logo']);
                $companyName = $siteSetting?->payload['site_name'] ?? "Masaya Trip PH";
            }

            if ($footerSetting) {
                $payload       = $footerSetting->payload;
                $fbLink        = $payload['social_facebook'] ?? $fbLink;
                $instagramLink = $payload['social_instagram'] ?? $instagramLink;
                $linkedinLink  = $payload['social_linkedin'] ?? $linkedinLink;
                $credits       = $payload['credits_webpage'];
            }

            $subject = $this->replaceTags($template->subject, $this->data, $emailTemplatesTags);
            $body    = $this->replaceTags($template->content, $this->data, $emailTemplatesTags);

            $htmlContent = "
        <div style='font-family: Arial, sans-serif; max-width: 800px; margin: auto;'>
            <div style='background: #f1f1f1; padding: 15px; text-align: center;'>
                <img src='" . $companyLogo . "' alt='Company Logo' style='max-width: 150px;'><br>
                <h2>$companyName</h2>
            </div>
            <div style='padding: 20px;'>
                $body
            </div>
            <div style='background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #666;'>
                <p>Follow us:</p>
                <a href=$fbLink style='margin: 0 10px;'>Facebook</a>
                <a href=$instagramLink style='margin: 0 10px;'>Twitter</a>
                <a href=$linkedinLink style='margin: 0 10px;'>LinkedIn</a>
                <p>$credits</p>
            </div>
        </div>";
            \Log::info('success sending email!');
            return $this->subject($subject)
                ->html($htmlContent);
        } catch (\Throwable $th) {
            \Debugbar::addMessage("dynamic email:" . $th->getMessage());
            Log::error("dynamic email:" . $th->getMessage());
            return null;
        }

    }
}
