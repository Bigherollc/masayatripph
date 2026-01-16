<?php

namespace Modules\Bookings\Transformers;

use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnifiedBookingResource extends JsonResource
{
    /**
     * Transform the resource into a unified array structure.
     * This resource handles hotel, tour, and dining bookings.
     */
    public function toArray(Request $request): array
    {
        // Determine booking type from transactionTypeId
        $booking_type = $this->getBookingType();

        // Get unified data based on type
        $unifiedData = $this->getUnifiedData($booking_type);

        return $unifiedData;
    }

    /**
     * Get booking type from transaction type ID
     */
    private function getBookingType(): string
    {
        $typeMap = [
            1 => 'hotel',
            2 => 'tour',
            4 => 'dining',
        ];

        return $typeMap[$this->transactionTypeId] ?? 'unknown';
    }

    /**
     * Get unified booking data based on type
     */
    private function getUnifiedData(string $booking_type): array
    {
        switch ($booking_type) {
            case 'hotel':
                return $this->getHotelData();
            case 'tour':
                return $this->getTourData();
            case 'dining':
                return $this->getDiningData();
            default:
                return $this->getDefaultData();
        }
    }

    /**
     * Format hotel booking data
     */
    private function getHotelData(): array
    {
        $hotel_details = $this->transactionHotelDetail;

        if (!$hotel_details || $hotel_details->count() === 0) {
            return $this->getDefaultData();
        }

        $hotelDetail = $hotel_details[0];
        $hotel = $hotelDetail->hotel;
        $room = $hotelDetail->room;
        $nights = count($hotel_details) ?? 1;

        // Cancellation Logic
        $cancellation = \App\Models\CancellationPolicy::where('hotelId', $hotel->id)->first();
        $cancelUntil = null;
        $isCancellable = true;
        $policyDescription = 'No Cancellation Policy';

        if ($cancellation) {
            $daysToCancel = $cancellation->daysToCancel;
            $checkInDate = Carbon::parse($hotelDetail->checkIn);
            $cancelUntilDate = $checkInDate->copy()->subDays($daysToCancel);

            $cancelUntil = $cancelUntilDate->format('Y-m-d');

            // If current date is greater than cancellation deadline (end of day)
            if (Carbon::now()->gt($cancelUntilDate->endOfDay())) {
                $isCancellable = false;
            }
            $policyDescription = $cancellation->policy;
        }

        return [
            'booking_type' => 'hotel',
            'title' => $hotel->hotelName ?? 'N/A',
            'city' => $hotel->city ?? 'N/A',
            'country' => $hotel->country ?? 'N/A',
            'quantity' => $hotelDetail->count ?? 1,
            'image' => $hotel->image ?? null,
            'location' => [
                'address' => $hotel->address ?? null,
                'latitude' => (float)($hotel->latitude ?? 0),
                'longitude' => (float)($hotel->longitude ?? 0),
            ],
            'check_in_date' => Carbon::parse($hotelDetail->checkIn)->format('D M d, Y'),
            'check_out_date' => Carbon::parse($hotelDetail->checkOut)->format('D M d, Y'),
            'customer_details' => [
                'adults' => $hotelDetail->adults ?? 0,
                'children' => $hotelDetail->children ?? 0,
                'rooms' => $hotelDetail->count ?? 0,
                'nights' => $nights,
            ],
            'details' => [
                'star_rating' => $hotel->starRating ?? null,
                'contact_number' => $hotel->contactNumber ?? null,
                'email' => $hotel->email ?? null,
                'check_in_time' => $hotel->checkIn ? Carbon::parse($hotel->checkIn)->format('g:i A') : null,
                'check_out_time' => $hotel->checkOut ? Carbon::parse($hotel->checkOut)->format('g:i A') : null,
                'room_type' => $room->roomType->type ?? 'N/A',
                'bed_configuration' => $room->roomType->bedConfiguration ?? 'N/A',
            ],
            'cancellation_info' => [
                'cancel_until' => $cancelUntil,
                'is_cancellable' => $isCancellable,
                'policy' => $policyDescription
            ]
        ];
    }

    /**
     * Format tour booking data
     */
    private function getTourData(): array
    {
        $tour_details = $this->transactionTravelPackageDetail;

        if (!$tour_details || $tour_details->count() === 0) {
            return $this->getDefaultData();
        }

        $tourDetail = $tour_details[0];
        $travel_package = $tourDetail->travelPackage;
        $voucher = $travel_package->voucher ?? null;

        // Safely get featured image
        $image = null;
        if ($voucher && $voucher->featured_image && $voucher->featured_image->first()) {
            $image = url('storage') . '/' . $voucher->featured_image->first()->imagePath;
        }

        return [
            'booking_type' => 'tour',
            'title' => $voucher->voucherName ?? 'N/A',
            'city' => $voucher->city ?? 'N/A',
            'country' => $voucher->country ?? 'N/A',
            'quantity' => $tourDetail->count ?? 1,
            'image' => $image,
            'location' => [
                'latitude' => (float)($travel_package->latitude ?? 0),
                'longitude' => (float)($travel_package->longitude ?? 0),
            ],
            'booking_date' => Carbon::parse($tourDetail->desiredDate)->format('D M d, Y'),
            'customer_details' => [
                'pax' => $tourDetail->pax ?? 0,
                'total_voucher' => $tourDetail->count ?? 0,
            ],
            'details' => [
                'voucher_no' => $tourDetail->voucherNo ?? null,
                'itinerary' => $travel_package->itinerary ?? null,
                'accommodation' => $travel_package->accommodation ?? null,
                'transportation' => $travel_package->transportation ?? null,
                'description' => $voucher->description ?? null,
            ],
        ];
    }

    /**
     * Format dining booking data
     */
    private function getDiningData(): array
    {
        $dining_details = $this->transactionDiningDetail;

        if (!$dining_details || $dining_details->count() === 0) {
            return $this->getDefaultData();
        }

        $diningDetail = $dining_details[0];
        $voucher_restaurant = $diningDetail->voucher;
        $restaurant = $voucher_restaurant->restaurant ?? null;

        // Safely get featured image
        $image = null;
        if ($restaurant && $restaurant->featuredImage && $restaurant->featuredImage->first()) {
            $image = url('storage') . '/' . $restaurant->featuredImage->first()->path;
        }

        // Safely get country name
        $country = 'N/A';
        if ($restaurant && $restaurant->country) {
            $country = $restaurant->country->name ?? 'N/A';
        }

        return [
            'booking_type' => 'dining',
            'title' => $restaurant->name ?? 'N/A',
            'city' => $restaurant->city ?? 'N/A',
            'country' => $country,
            'quantity' => $diningDetail->count ?? 1,
            'image' => $image,
            'location' => [
                'address' => $restaurant->street_address ?? null,
                'latitude' => (float)($restaurant->latitude ?? 0),
                'longitude' => (float)($restaurant->longitude ?? 0),
            ],
            'booking_date' => Carbon::now()->format('D M d, Y'),
            'customer_details' => [
                'vouchers' => $diningDetail->count ?? 0,
            ],
            'details' => [
                'voucher_no' => $diningDetail->voucherNo ?? null,
                'voucher_name' => $voucher_restaurant->name ?? 'N/A',
                'validity_to' => $voucher_restaurant->validity_to ?? 'N/A',
                'discount_type' => $voucher_restaurant->discount_type ?? null,
                'discount_value' => $voucher_restaurant->discount_value ?? null,
                'description' => $voucher_restaurant->description ?? null,
                'contact_email' => $restaurant->contact_email ?? null,
                'contact_number' => $restaurant->contact_number ?? null,
            ],
        ];
    }

    /**
     * Get default/fallback data structure
     */
    private function getDefaultData(): array
    {
        return [
            'booking_type' => 'unknown',
            'title' => 'N/A',
            'city' => 'N/A',
            'country' => 'N/A',
            'quantity' => 0,
            'image' => null,
            'location' => null,
            'customer_details' => null,
            'details' => null,
        ];
    }
}
