<?php

namespace Modules\Bookings\Transformers;

use App\Models\Facility;
use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $hotel_details = $this->transactionHotelDetail;
        $nights = count($hotel_details) ?? 1;

        $hotel = $hotel_details[0]->hotel;
        $cancellation = $hotel->cancellation[0];
        $room = $hotel_details[0]->room;
        $days_left = Carbon::parse(Carbon::now())->diffInDays(Carbon::parse($hotel_details[0]->checkIn));

        return [
            'adults' => $hotel_details[0]->adults,
            'children' => $hotel_details[0]->children,
            'check_in' => Carbon::parse($hotel_details[0]->checkIn)->format('D M d'),
            'check_out' => Carbon::parse($hotel_details[0]->checkOut)->format('D M d'),
            'days_left' => $days_left,
            'can_be_cancelled' => (boolean) isset($hotel->cancellation[0]) ? ($days_left >= $cancellation->daysLeft ? true : false ): false,
            'nights' => $nights,
            'rooms' => $hotel_details[0]->count,
            'hotel' => [
                'name' => $hotel->hotelName,
                'description' => $hotel->description,
                'address' => $hotel->address,
                'city' => $hotel->city,
                'country' => $hotel->country,
                'image' => $hotel->image,
                'star_rating' => $hotel->starRating,
                'latitude' => (float)$hotel->latitude,
                'longitude' => (float)$hotel->longitude,
                'check_in' =>  Carbon::parse($hotel->checkIn)->format('g:i A'),
                'check_out' =>  Carbon::parse($hotel->checkOut)->format('g:i A'),
                'contact_number' => $hotel->contactNumber,
                'email' => $hotel->email,
                'facilities' => FacilityResource::collection($hotel->hotelFacility),
                'room' => [
                    'price' =>  (new MasayaServices)->convert($room->sellingPrice)->format(),
                    'masaya_points_price' =>  $room->masayaPoints,
                    'type' => $room->roomType->type,
                    'bed_configuration' => $room->roomType->bedConfiguration,
                    'description' => $room->roomType->description,
                    'amenities' => $this->when(isset($room->ratePlan->inclusion),
                        function () use($room) {
                            return  AmenityResource::collection($room->ratePlan->inclusion);
                        }
                    ),
                    'images' => ImageResource::collection($room->roomType->roomImage)
                ]
            ]
        ];
    }
}
