<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Add indexes to the hotels table
        Schema::table('hotels', function (Blueprint $table) {
            $table->fullText(['hotelName', 'city']); // Full-text search for hotelName and city
            $table->index(['hotelName', 'status', 'city'], 'idx_hotels_search'); // Composite index for filtering
            $table->index('status', 'idx_hotels_status'); // Index for filtering by status
            $table->index('propertyTypeId', 'idx_hotels_property_type_id'); // For filtering by property type
        });

        // Add indexes to the rooms table
        Schema::table('rooms', function (Blueprint $table) {
            $table->index('hotelId', 'idx_rooms_hotel_id'); // For joining with hotels
            $table->index('roomTypeId', 'idx_rooms_room_type_id'); // For joining with room types
            $table->index('date', 'idx_rooms_date'); // For filtering by date range
            $table->index('sellingPrice', 'idx_rooms_selling_price'); // For filtering by price range
            $table->index('status', 'idx_rooms_status'); // For filtering by status
            $table->index('masayaPoints', 'idx_rooms_masaya_points'); // For filtering by points
        });

        // Add indexes to the roomDiscountRates table
        Schema::table('roomDiscountRates', function (Blueprint $table) {
            $table->index('hotelId', 'idx_room_discount_rates_hotel_id'); // For joining with hotels
            $table->index('validFrom', 'idx_room_discount_rates_valid_from'); // For filtering by validity range
            $table->index('validUntil', 'idx_room_discount_rates_valid_until'); // For filtering by validity range
            $table->index('status', 'idx_room_discount_rates_status'); // For filtering by status
        });

        // Add indexes to the hotelFacilities table
        Schema::table('hotelFacilities', function (Blueprint $table) {
            $table->index('hotelId', 'idx_hotel_facilities_hotel_id'); // For joining with hotels
            $table->index('facilityId', 'idx_hotel_facilities_facility_id'); // For joining with facilities
            $table->index('isHighlight', 'idx_hotel_facilities_is_highlight'); // For filtering by highlight status
        });

        // Add indexes to the roomTypes table
        Schema::table('roomTypes', function (Blueprint $table) {
            $table->index('hotelId', 'idx_room_types_hotel_id'); // For joining with hotels
            $table->index('adultMax', 'idx_room_types_adult_max'); // For filtering by room capacity
        });

        // Add indexes to the ratePlans table
        Schema::table('ratePlans', function (Blueprint $table) {
            $table->index('hotelId', 'idx_rate_plans_hotel_id'); // For joining with hotels
            $table->index('status', 'idx_rate_plans_status'); // For filtering by status
        });

        // Add indexes to the facilities table
        Schema::table('facilities', function (Blueprint $table) {
            $table->index('categoryId', 'idx_facilities_category_id'); // For filtering by category
            $table->index('facility', 'idx_facilities_facility'); // For searching by facility name
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Remove indexes from the hotels table
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropFullText(['hotelName', 'city', 'postalCode']); // Drop full-text index
            $table->dropIndex('idx_hotels_search'); // Drop composite index
            $table->dropIndex('idx_hotels_status'); // Drop status index
            $table->dropIndex('idx_hotels_property_type_id'); // Drop propertyTypeId index
        });

        // Remove indexes from the rooms table
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropIndex('idx_rooms_hotel_id'); // Drop hotelId index
            $table->dropIndex('idx_rooms_room_type_id'); // Drop roomTypeId index
            $table->dropIndex('idx_rooms_date'); // Drop date index
            $table->dropIndex('idx_rooms_selling_price'); // Drop sellingPrice index
            $table->dropIndex('idx_rooms_status'); // Drop status index
            $table->dropIndex('idx_rooms_masaya_points'); // Drop masayaPoints index
        });

        // Remove indexes from the roomDiscountRates table
        Schema::table('roomDiscountRates', function (Blueprint $table) {
            $table->dropIndex('idx_room_discount_rates_hotel_id'); // Drop hotelId index
            $table->dropIndex('idx_room_discount_rates_valid_from'); // Drop validFrom index
            $table->dropIndex('idx_room_discount_rates_valid_until'); // Drop validUntil index
            $table->dropIndex('idx_room_discount_rates_status'); // Drop status index
        });

        // Remove indexes from the hotelFacilities table
        Schema::table('hotelFacilities', function (Blueprint $table) {
            $table->dropIndex('idx_hotel_facilities_hotel_id'); // Drop hotelId index
            $table->dropIndex('idx_hotel_facilities_facility_id'); // Drop facilityId index
            $table->dropIndex('idx_hotel_facilities_is_highlight'); // Drop isHighlight index
        });

        // Remove indexes from the roomTypes table
        Schema::table('roomTypes', function (Blueprint $table) {
            $table->dropIndex('idx_room_types_hotel_id'); // Drop hotelId index
            $table->dropIndex('idx_room_types_adult_max'); // Drop adultMax index
        });

        // Remove indexes from the ratePlans table
        Schema::table('ratePlans', function (Blueprint $table) {
            $table->dropIndex('idx_rate_plans_hotel_id'); // Drop hotelId index
            $table->dropIndex('idx_rate_plans_status'); // Drop status index
        });

        // Remove indexes from the facilities table
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropIndex('idx_facilities_category_id'); // Drop categoryId index
            $table->dropIndex('idx_facilities_facility'); // Drop facility index
        });
    }
};
