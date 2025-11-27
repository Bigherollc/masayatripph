<?php

namespace Modules\Hotels\Services;

use App\Models\Hotel;
use App\Models\ActionHistory;
use App\Models\Room;

class HotelQueryService
{
    /**
     * Build the hotel query with filters.
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function buildQuery(array $filters)
    {
        return Hotel::query()
            ->with('hotelPropertyType')
            ->select([
                'id',
                'hotelName',
                'contactNumber',
                'city',
                'status',
                'isFeatured',
                'propertyTypeId',
            ])
            ->when($filters['propertyType'] && $filters['propertyType'] !== 'all', function ($query) use ($filters) {
                $query->where('propertyTypeId', $filters['propertyType']);
            })
            ->when($filters['status'] !== null && $filters['status'] !== 'all', function ($query) use ($filters) {
                $query->where('status', (int) $filters['status']);
            })
            ->when($filters['featured'] !== null && $filters['featured'] !== 'all', function ($query) use ($filters) {
                $query->where('isFeatured', (int) $filters['featured']);
            })
            ->when($filters['search'], function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('hotelName', 'like', "%{$filters['search']}%")
                        ->orWhere('contactNumber', 'like', "%{$filters['search']}%")
                        ->orWhere('city', 'like', "%{$filters['search']}%")
                        ->orWhereHas('hotelPropertyType', function ($q) use ($filters) {
                            $q->where('propertyType', 'like', "%{$filters['search']}%");
                        });
                });
            })
            ->orderBy('created_at', 'desc');
    }

    public function deleteHotelById($id)
    {
        $hotel = Hotel::find($id);

        if (!$hotel) {
            throw new \Exception('Hotel not found.');
        }

        ActionHistory::create([
            'userId' => auth()->id(),
            'action' => 'Delete Hotel',
            'description' => 'Deleted '.$hotel->hotelName.' in Hotels',
        ]);

        $hotel->delete();
    }

    /**
     * Get all featured hotels with their primary image and filtered rooms.
     *
     * @param bool $featured
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getFeatured($featured = true)
    {
        $today = date(format: 'Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));

        return Hotel::where('status', 1)
            ->where('isFeatured', $featured)
            // ->whereHas('room.ratePlan', function ($q) {
            //     $q->where('status', 1);
            // })
            // ->whereHas('room', function ($q) use ($today) {
            //     $q->where('status', 1)
            //       ->where('date', '>=', $today)
            //       ->where('availability', '>', 0)
            //       ->where('sellingPrice', '>', 0)
            //       ->where('masayaPoints', '>', 0);
            // })
            // ->whereHas('roomType')
            ->with([
                'hotelImage' => function ($q) {
                    $q->where('isPrimary', 1);
                },
                'room' => function ($q) use ($today, $tomorrow) {
                    $q->where('status', 1)
                        ->where('date', '>=', $today)
                        ->where('availability', '>', 0)
                        ->where('sellingPrice', '>', 0)
                        ->where('masayaPoints', '>', 0)
                        ->whereHas('ratePlan', function ($q) {
                            $q->where('status', 1);
                        })
                        ->whereHas('roomType.roomImage')
                        ->with(['roomType.roomImage' => function ($q) {
                            $q->orderBy('isPrimary', 'DESC');
                        }])
                        ->select(
                            '*',
                            \DB::raw('MIN(sellingPrice) as minPrice'),
                            \DB::raw('MIN(masayaPoints) as minMasayaPoints'),
                            \DB::raw('MIN(availability) - IFNULL((
                                SELECT SUM(thd.count)
                                FROM transactionHotelDetails thd
                                WHERE thd.roomId = rooms.id
                                AND thd.checkIn <= "' . $tomorrow . '"
                                AND thd.checkOut > "' . $today . '"
                            ), 0) as availableRooms')
                        )
                        ->groupBy('id')
                        ->having('availability', '>=', 1);
                }
            ])
            ->get();
    }

    /**
     * Get all featured hotels price range with their primary image and filtered rooms.
     *
     * @param bool $featured
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getFeaturedPriceRange($featured = true)
    {
        $today = date(format: 'Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));

       $rooms = Room::where('status', 1)
                ->where('date', '>=', $today)
                ->where('availability', '>', 0)
                ->where('sellingPrice', '>', 0)
                ->whereHas('hotel', function ($q) use ($featured) {
                    $q->where('hotels.status', 1)
                    ->where('isFeatured', $featured);
                })
                ->whereHas('ratePlan', function ($q) {
                    $q->where('status', 1);
                })
                ->whereHas('hotel.roomType') // Indirect roomType check
                ->get();

        return $rooms->map(fn ($room) => round((float) $room->converted_price_raw, 2));

    }

    /**
     * Get global price range from all available rooms (for slider bounds)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getGlobalPriceRange()
    {
        $today = date(format: 'Y-m-d');

        $rooms = Room::where('status', 1)
                ->where('date', '>=', $today)
                ->where('availability', '>', 0)
                ->where('sellingPrice', '>', 0)
                ->where('masayaPoints', '>', 0)
                ->whereHas('hotel', function ($q) {
                    $q->where('status', 1);
                })
                ->whereHas('ratePlan', function ($q) {
                    $q->where('status', 1);
                })
                ->whereHas('roomType')
                ->get();

        return $rooms->map(fn ($room) => round((float) $room->converted_price_raw, 2));
    }

    /**
     * Fetch a hotel by its ID with related data.
     *
     * @param int $id
     * @return \App\Models\Hotel|null
     */
    public function fetchHotel($id)
    {
        return Hotel::with([
                'contactPerson.user.hotelUser' => function ($query) use ($id) {
                    $query->where('hotelId', $id);
                },
                'propertyType',
                'hotelImage',
                'hotelFacility.facility',
                'cancellation',
                'termsAndConditions'
            ])
            ->where('id', $id)
            ->first();
    }
}
