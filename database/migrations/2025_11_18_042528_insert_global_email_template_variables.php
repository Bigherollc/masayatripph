<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // DB::table('email_template_variables')->insert([
        //     ['email_template_id' => null, 'variable_key' => '[BookingConfirmationNumber]', 'variable_value' => 'booking_confirmation_number', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[UserMemberID]', 'variable_value' => 'member_id', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[FirstName]', 'variable_value' => 'firstName', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[LastName]', 'variable_value' => 'lastName', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[MemberStatus]', 'variable_value' => 'memberStatus', 'global' => 1], // fixed
        //     ['email_template_id' => null, 'variable_key' => '[AccountCreationDate]', 'variable_value' => 'account_creation_date', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[TransactionID]', 'variable_value' => 'transaction_id', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[BookingDate]', 'variable_value' => 'booking_date', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[TotalAmountPaid]', 'variable_value' => 'amount_paid', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[CurrencyCode]', 'variable_value' => 'currency', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[PaymentMethod]', 'variable_value' => 'payment_method', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[CancellationPolicyURL]', 'variable_value' => 'cancellationPolicyURL', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[HotelName]', 'variable_value' => 'hotelName', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[HotelAddress]', 'variable_value' => 'hotelAddress', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[CheckInDate]', 'variable_value' => 'checkInDate', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[CheckOutDate]', 'variable_value' => 'checkOutDate', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[NumberOfNights]', 'variable_value' => 'numberOfNights', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[RoomType]', 'variable_value' => 'roomType', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[NumberOfGuests]', 'variable_value' => 'numberOfGuests', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[HotelConfirmationCode]', 'variable_value' => 'hotelConfirmationCode', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[TourName]', 'variable_value' => 'tourName', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[TourDate]', 'variable_value' => 'tourDate', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[TourTime]', 'variable_value' => 'tourTime', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[MeetingPoint]', 'variable_value' => 'meetingPoint', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[TourOperatorContact]', 'variable_value' => 'tourOperatorContact', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[SpecialRequests]', 'variable_value' => 'specialRequests', 'global' => 1],

        //     // Dining
        //     ['email_template_id' => null, 'variable_key' => '[RestaurantName]', 'variable_value' => 'restaurantName', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[ReservationDate]', 'variable_value' => 'reservationDate', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[ReservationTime]', 'variable_value' => 'reservationTime', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[QrCode]', 'variable_value' => 'qrCode', 'global' => 1], // fixed lowercase
        //     ['email_template_id' => null, 'variable_key' => '[PartySize]', 'variable_value' => 'partySize', 'global' => 1],

        //     // Community
        //     ['email_template_id' => null, 'variable_key' => '[CommunityBlogTitle]', 'variable_value' => 'blog_title', 'global' => 1],
        //     ['email_template_id' => null, 'variable_key' => '[CommunityDateEntered]', 'variable_value' => 'date_entered', 'global' => 1],
        // ]);
    }

    public function down(): void
    {
        // Optional: delete by keys if needed
    }
};
