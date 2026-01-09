<?php

namespace Modules\Hotels\Repositories;

use App\Models\FacilityCategory;
use App\Models\Hotel;
use App\Models\HotelUserReviews;
use App\Models\Room;
use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HotelRepository
{
    /**
     * Fetch hotel details along with available rooms and facility categories.
     *
     * @param int $id
     * @param Request $request
     * @return array
     */
    public function getHotelDetails($id, Request $request): array
    {
        try {
            // Fetch hotel with related data
            $hotel = Hotel::with([
                'hotelFacility.facility.category',
                'hotelFacility' => function ($query) {
                    $query->orderBy('isHighlight', 'DESC');
                },
                'roomType.roomImage',
                'cancellation',
                'termsAndConditions',
                'hotelImage' => function ($query) {
                    $query->orderBy('isPrimary', 'DESC');
                }
            ])->where('id', $id)->firstOrFail();

            // Date handling
            $startDate = $request->filled('startDate')
                ? Carbon::parse($request->input('startDate'))->format('Y-m-d')
                : Carbon::today()->format('Y-m-d');

            $endDate = $request->filled('endDate')
                ? Carbon::parse($request->input('endDate'))->format('Y-m-d')
                : null;

            session(['startDate' => $startDate, 'endDate' => $endDate]);

            // Fetch available rooms based on filtering conditions
            $roomsQuery = Room::query()
                ->where('hotelId', $id)
                ->where('status', 1)
                ->where('availability', '>=', (int) $request->input('rooms', 1))
                ->where('sellingPrice', '>', 0)
                ->where('masayaPoints', '>', 0)
                ->whereHas('ratePlan', function ($query) {
                    $query->where('status', 1);
                })
                ->whereHas('roomType', function ($query) use ($request) {
                    $query->where('status', 1)
                        ->where('adultMax', '>=', (int) $request->input('adults', 1));
                })
                ->whereHas('roomType.roomImage')
                ->with([
                    'ratePlan.inclusion.amenity',
                    'discountRate',
                    'roomType.roomImage' => function ($query) {
                        $query->orderBy('isPrimary', 'DESC');
                    }
                ])
                ->whereDate('date', '>=', $startDate);

            if ($endDate) {
                $roomsQuery->whereDate('date', '<=', $endDate);
            }

            // Grouping and pricing aggregation
            $roomsQuery->groupBy('roomTypeId', 'ratePlanId')
                ->select(
                    'roomTypeId',
                    'ratePlanId',
                    DB::raw('MIN(sellingPrice) as price'),
                    DB::raw('MIN(masayaPoints) as masayaPoints')
                )
                ->orderBy('price');

            // Fetch the rooms
            $rooms = $roomsQuery->get();

            // Fetch facility categories related to the hotel
            $categories = FacilityCategory::whereHas('facility.hotelFacility', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })->get();

            // Apply sorting if provided
            if ($request->filled('sortBy')) {
                $sort = explode('|', $request->input('sortBy'));
                $rooms = ($sort[1] === 'asc') ? $rooms->sortBy('price') : $rooms->sortByDesc('price');
            }

            $hotel->hotelName = app(MasayaServices::class)->translate($hotel->hotelName, '');
            $hotel->description = app(MasayaServices::class)->translate($hotel->description, '');
            return [
                'hotel' => $hotel,
                'rooms' => $rooms,
                'categories' => $categories
            ];
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    /**
     * Fetch hotel reviews, user ratings, and room ratings.
     *
     * @param int $id
     * @return array
     */
    public function getHotelReviews($id): array
    {
        try {
            // Fetch user reviews with ratings and associated users/hotels
            $hotelUserReviews = HotelUserReviews::where('hotelId', $id)
                ->with(['user.hotelUserReview', 'hotel.hotelUserReview'])
                ->where('status', 1)
                ->select('*')
                ->addSelect(DB::raw('cleanliness + facilities + valueForMoney + service + location as userRating'))
                ->orderBy('userRating', 'DESC')
                ->get();

            // Calculate room-specific average ratings
            $roomReviews = HotelUserReviews::where('hotelId', $id)
                ->where('status', 1)
                ->groupBy('roomTypeId')
                ->select(DB::raw('((cleanliness + facilities + valueForMoney + service + location)/5) as userRating, roomTypeId'))
                ->get();

            // Calculate individual user ratings
            foreach ($hotelUserReviews as $review) {
                $sum = $review->cleanliness + $review->facilities + $review->valueForMoney + $review->service + $review->location;
                $review->average = $sum / 5;
            }

            // Calculate overall hotel average rating
            $reviews = HotelUserReviews::where('hotelId', $id)
                ->where('status', 1)
                ->select(
                    DB::raw('AVG(cleanliness) as cleanliness'),
                    DB::raw('AVG(facilities) as facilities'),
                    DB::raw('AVG(valueForMoney) as valueForMoney'),
                    DB::raw('AVG(service) as service'),
                    DB::raw('AVG(location) as location')
                )
                ->first();

            $average = ($reviews->cleanliness + $reviews->facilities + $reviews->valueForMoney + $reviews->service + $reviews->location) / 5;

            return [
                'hotelUserReviews' => $hotelUserReviews,
                'reviews' => $reviews,
                'average' => $average,
                'roomReviews' => $roomReviews
            ];
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function fetchHotel($id)
    {
        try {
            $hotel = Hotel::with('contactPerson')->with('contactPerson.user.hotelUser', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->with('propertyType')
                ->with('hotelImage')
                ->with('hotelFacility.facility')
                ->with('cancellation')
                ->with('termsAndConditions')
                ->where('id', $id)
                ->first();

            return $hotel;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
