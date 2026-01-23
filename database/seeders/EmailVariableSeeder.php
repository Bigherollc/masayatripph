<?php

namespace Database\Seeders;

use App\Models\EmailTemplateVariable;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmailVariableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Predefined tag mappings
        $predefinedTags = [
            // General / Branding
            '[ClientName]'            => 'client_name',
            '[WebsiteName]'           => 'website_name',
            '[WebsiteURL]'            => 'website_url',
            '[SupportPhoneNumber]'    => 'support_phone_number',
            '[SupportEmail]'          => 'support_email',
            '[SocialMediaLinks]'      => 'social_media_links',

            // User/Member Account & Welcome
            '[UserMemberID]'          => 'user_member_id',
            '[FirstName]'             => 'first_name',
            '[LastName]'              => 'last_name',
            '[ResetPasswordLink]'     => 'reset_password_link',
            '[ExpirationTime]'        => 'expiration_time',
            '[MemberStatus]'          => 'member_status',
            '[AccountCreationDate]'   => 'account_creation_date',

            // Booking/Transaction Details (General)
            '[TransactionID]'         => 'transaction_id',
            '[TransactionNumber]'     => 'transaction_number',
            '[BookingConfirmationNumber]' => 'booking_confirmation_number',
            '[BookingDate]'           => 'booking_date',
            '[TotalAmountPaid]'       => 'total_amount_paid',
            '[CurrencyCode]'          => 'currency_code',
            '[PaymentMethod]'         => 'payment_method',
            '[CancellationPolicyURL]' => 'cancellation_policy_url',
            '[VoucherID]'             => 'voucher_id',
            '[VoucherName]'             => 'voucher_name',


            // Legacy mappings for backward compatibility
            '[Payment Reference No.]' => 'payment_reference_no',
            '[Unit Price]'            => 'unit_price',
            '[Total Price]'           => 'total_price',
            '[Currency]'              => 'currency',
            '[Amount Paid]'           => 'amount_paid',
            '[AmountPaid]'            => 'amount_paid',
            '[Receipt]'               => 'receipt',

            // Hotel Confirmation Specific
            '[HotelName]'             => 'hotel_name',
            '[HotelAddress]'          => 'hotel_address',
            '[CheckInDate]'           => 'check_in_date',
            '[CheckOutDate]'          => 'check_out_date',
            '[NumberOfNights]'        => 'number_of_nights',
            '[RoomType]'              => 'room_type',
            '[NumberOfGuests]'        => 'number_of_guests',
            '[HotelConfirmationCode]' => 'hotel_confirmation_code',

            // Tour Specific
            '[TourName]'              => 'tour_name',
            '[TourDate]'              => 'tour_date',
            '[TourTime]'              => 'tour_time',
            '[MeetingPoint]'          => 'meeting_point',
            '[TourOperatorContact]'   => 'tour_operator_contact',

            // Dining/Restaurant Specific
            '[RestaurantName]'        => 'restaurant_name',
            '[ReservationDate]'       => 'reservation_date',
            '[ReservationTime]'       => 'reservation_time',
            '[PartySize]'             => 'party_size',
            '[SpecialRequests]'       => 'special_requests',
            '[QrCode]'                => 'qr_code',

            // Community & Partner Sign-Up
            '[Community Blog Tittle]' => 'community_blog_title',
            '[Community Date entered]' => 'community_date_entered',

            // Transport
            '[OTP]'                   => 'otp',
            '[VehicleName]'           => 'vehicle_name',
            '[PlateNumber]'           => 'plate_number',
            '[PickupLocation]'        => 'pickup_location',
            '[DropoffLocation]'       => 'dropoff_location',
            '[PickupDateTime]'        => 'pickup_datetime',
        ];
        EmailTemplateVariable::truncate();
        foreach ($predefinedTags as $tag => $variable) {
            EmailTemplateVariable::updateOrCreate([
                'variable_key' => $tag,
            ], [
                'variable_value' => $variable,
                'global' => true,
            ]);
        }
    }
}
