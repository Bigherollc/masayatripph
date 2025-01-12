<?php

namespace App\Http\Controllers\CustomerPages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;

class HotelController extends Controller
{
    public function showHotelRooms(Request $request, $id = null)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $id = $id != null ? Crypt::decryptString($id) : null;
            $response = $client->request('GET', config('app.url').'/api/public/hotelRooms/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
                'json' => [
                    // 'amenityIds' => $request->input('amenity'),
                    'facilityIds' => $request->input('facility'),
                    'propertyTypeIds' => $request->input('propertyType'),
                ],
            ]);
            $rooms = json_decode($response->getBody()->getContents(), true);

            $hotelRoomCount = 0;
            foreach ($rooms['rooms'] as $room) {
                $hotelRoomCount += $room['noOfRooms'];
            }

            // $response = $client->request('GET', config('app.url') . '/api/public/amenities',[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'No Auth',
            //     ]
            // ]);
            // $amenities = json_decode($response->getBody()->getContents(),true);

            // $ctr = 0;
            // foreach($amenities['amenities'] as $amenity)
            // {
            //     $amenities['amenities'][$ctr]['count'] = 0;
            //     foreach($rooms['amenityCount'] as $count)
            //     {
            //         if($count['amenityId'] == $amenity['id'])
            //         {
            //             $amenities['amenities'][$ctr]['count'] += $count['count'];
            //         }
            //     }

            //     $ctr++;
            // }

            $response = $client->request('GET', config('app.url').'/api/public/facilities', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);
            $facilities = json_decode($response->getBody()->getContents(), true);

            $ctr1 = 0;
            foreach ($facilities['facilities'] as $facility) {
                $facilities['facilities'][$ctr1]['count'] = 0;
                foreach ($rooms['facilityCount'] as $count) {
                    if ($count['facilityId'] == $facility['id']) {
                        $facilities['facilities'][$ctr1]['count'] += $count['count'];
                    }
                }

                $ctr1++;
            }

            $response = $client->request('GET', config('app.url').'/api/public/propertyType', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);

            $propertyTypes = json_decode($response->getBody()->getContents(), true);

            $ctr2 = 0;
            foreach ($propertyTypes['propertyTypes'] as $propertyType) {
                $propertyTypes['propertyTypes'][$ctr2]['count'] = 0;
                foreach ($rooms['propertyCount'] as $count) {
                    if ($count['propertyTypeId'] == $propertyType['id']) {
                        $propertyTypes['propertyTypes'][$ctr2]['count'] += $count['count'];
                    }
                }

                $ctr2++;
            }

            return view('customer.hotels.index', [
                'rooms' => $rooms,
                'count' => count($rooms['rooms']),
                'hotelId' => $id,
                'hotelRoomCount' => $hotelRoomCount,
                // 'amenities' => $amenities,
                'facilities' => $facilities,
                'highestPrice' => $rooms['highestPrice'],
                'lowestPrice' => $rooms['lowestPrice'],
                'propertyTypes' => $propertyTypes,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function showHotelRoomDetails($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $id = $id != null ? Crypt::decryptString($id) : null;
            $response = $client->request('GET', config('app.url').'/api/public/hotelRoom/details/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);
            $roomType = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/public/room/dates/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);
            $dates = json_decode($response->getBody()->getContents(), true);

            // return $roomType;

            return view('customer.hotels.details', [
                'room' => $roomType['roomType'],
                'dates' => $dates,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getRoomAvailability(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            // $id = $id != null ? Crypt::decryptString($id) : null;
            $response = $client->request('GET', config('app.url').'/api/public/room/availability', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
                'json' => [
                    'date' => $request->input('date'),
                    'roomTypeId' => $request->input('roomTypeId'),
                    'ratePlanId' => $request->input('ratePlanId'),
                    'currency' => $request->input('currency'),
                    'noOfRooms' => $request->input('noOfRooms'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return $response;

            // return view('customer.hotels.details', [
            //     'room' => $roomType['roomType'],
            // ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function listHotel(Request $request)
    {
        //        Session::put([
        //            'destination' => $request->input('destination'),
        //            'dates' => $request->input('dates'),
        //            'others' => $request->input('others'),
        //        ]);
        //
        //        $client = new \GuzzleHttp\Client();
        //        $response = $client->request('GET', config('app.url') . '/api/public/hotel/search' ,[
        //            'headers' => [
        //                'Accept' => 'application/json',
        //                'Authorization' => 'No Auth',
        //            ],
        //            'json' => [
        //                'destination' => $request->input('destination'),
        //                'dates' => $request->input('dates'),
        //                'others' => $request->input('others'),
        //                'facilityIds' => $request->input('facility'),
        //                'propertyTypeIds' => $request->input('propertyType'),
        //                'sortBy' => $request->input('sortBy'),
        //                'page' => $request->input('page'),
        //                'minPrice' => $request->input('minPrice'),
        //                'maxPrice' => $request->input('maxPrice'),
        //                'rating' => $request->input('rating'),
        //
        //            ]
        //        ]);
        //        $hotels = json_decode($response->getBody()->getContents(),true);
        //
        //        $response = $client->request('GET', config('app.url') . '/api/public/facilities',[
        //            'headers' => [
        //                'Accept' => 'application/json',
        //                'Authorization' => 'No Auth',
        //            ]
        //        ]);
        //        $facilities = json_decode($response->getBody()->getContents(),true);
        //
        //        $ctr1 = 0;
        //        foreach($facilities['facilities'] as $facility)
        //        {
        //            $facilities['facilities'][$ctr1]['count'] = 0;
        //            foreach($hotels['facilityCount'] as $count)
        //            {
        //                if($count['facilityId'] == $facility['id'])
        //                {
        //                    $facilities['facilities'][$ctr1]['count'] += $count['count'];
        //                }
        //            }
        //
        //            $ctr1++;
        //        }
        //
        //        $response = $client->request('GET', config('app.url') . '/api/public/facilityCategory',[
        //            'headers' => [
        //                'Accept' => 'application/json',
        //                'Authorization' => 'No Auth',
        //            ],
        //        ]);
        //        $categories = json_decode($response->getBody()->getContents(),true);
        //
        //        $response = $client->request('GET', config('app.url') . '/api/public/propertyType',[
        //            'headers' => [
        //                'Accept' => 'application/json',
        //                'Authorization' => 'No Auth',
        //            ],
        //        ]);
        //        $propertyTypes = json_decode($response->getBody()->getContents(),true);
        //
        //        $ctr2 = 0;
        //        foreach($propertyTypes['propertyTypes'] as $propertyType)
        //        {
        //            $propertyTypes['propertyTypes'][$ctr2]['count'] = 0;
        //            foreach($hotels['propertyCount'] as $count)
        //            {
        //                if($count['propertyTypeId'] == $propertyType['id'])
        //                {
        //                    $propertyTypes['propertyTypes'][$ctr2]['count'] += $count['count'];
        //                }
        //            }
        //
        //            $ctr2++;
        //        }
        //
        //        // Adding this to load next page
        //        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        //        $perPage = 12; // items per page
        //        $currentItems = $hotels['hotels']['data'];
        //        $paginatedItems = new LengthAwarePaginator(
        //            $currentItems,
        //            $hotels['hotelsCount'],
        //            $perPage,
        //            $currentPage,
        //            ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => [
        //                                                                'propertyType' => $request->input('propertyType'),
        //                                                                'destination' => $request->input('destination'),
        //                                                                'dates' => $request->input('dates'),
        //                                                                'others' => $request->input('others'),
        //                                                                'facilityIds' => $request->input('facility'),
        //                                                                'sortBy' => $request->input('sortBy')]]
        //        );

        //        return view('customer.hotels.listHotel', [
        //            'total' => $hotels['hotelsCount'],
        //            'hotels' => $hotels['hotels']['data'],
        //            'facilities' => $facilities['facilities'],
        //            'propertyTypes' => $propertyTypes['propertyTypes'],
        //            'categories' => $categories['categories'],
        //            'paginatedItems' => $paginatedItems
        //        ]);
        return view('customer.hotels.listHotel');

    }

    public function hotelPage($id, Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', config('app.url').'/api/public/hotel/details/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ], 'json' => [
                    'sortBy' => $request->input('sortBy'),
                    'dates' => $request->input('dates'),
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/public/hotel/reviews/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);
            $reviews = json_decode($response->getBody()->getContents(), true);

            $ctr = 0;
            foreach ($hotel['rooms'] as $room) {
                $hotel['rooms'][$ctr]['userRating'] = 0;
                foreach ($reviews['roomReviews'] as $roomReview) {
                    if ($room['roomTypeId'] == $roomReview['roomTypeId']) {
                        $hotel['rooms'][$ctr]['userRating'] = $roomReview['userRating'];
                    }
                }

                $ctr++;
            }

            return view('customer.hotels.hotelPage', [
                'hotel' => $hotel['hotel'],
                'rooms' => $hotel['rooms'],
                'categories' => $hotel['categories'],
                'reviews' => $reviews,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function hotelRoomDetail(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', config('app.url').'/api/public/room/details/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ], 'json' => [
                    'dates' => $request->input('dates'),
                ],
            ]);
            $room = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/public/room/reviews/'.$room['room'][0]['roomTypeId'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
            ]);
            $reviews = json_decode($response->getBody()->getContents(), true);

            $cleanliness = ($reviews['reviews'][0]['cleanliness'] / 5) * 100;
            $facilities = ($reviews['reviews'][0]['facilities'] / 5) * 100;
            $valueForMoney = ($reviews['reviews'][0]['valueForMoney'] / 5) * 100;
            $service = ($reviews['reviews'][0]['service'] / 5) * 100;
            $location = ($reviews['reviews'][0]['location'] / 5) * 100;
            $noOfReviews = count($reviews['hotelUserReviews']);

            $roomTypeId = $room['room'][0]['roomTypeId'];
            $ratePlanId = $room['room'][0]['ratePlanId'];
            $response = $client->request('GET', config('app.url').'/api/public/room/dates/'.$roomTypeId.'/'.$ratePlanId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ], 'json' => [
                    'currency' => Session::get('currency') ? Session::get('currency') : 'PHP',
                ],
            ]);
            $dates = json_decode($response->getBody()->getContents(), true);

            // return $dates;

            $response = $client->request('GET', config('app.url').'/api/public/room/availability', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
                'json' => [
                    'date' => ! empty(Session::get('dates')) ? Session::get('dates') : date('Y-m-d'),
                    'roomTypeId' => $room['room'][0]['roomTypeId'],
                    'ratePlanId' => $room['room'][0]['ratePlanId'],
                    'currency' => Session::get('currency') ? Session::get('currency') : 'PHP',
                    'noOfRooms' => 1,
                ],
            ]);
            $computation = json_decode($response->getBody()->getContents(), true);

            return view('customer.hotels.hotelRoomDetail', [
                'room' => $room['room'],
                'reviews' => $reviews,
                'cleanliness' => $cleanliness,
                'facilities' => $facilities,
                'valueForMoney' => $valueForMoney,
                'service' => $service,
                'location' => $location,
                'isAuthor' => 0,
                'noOfReviews' => $noOfReviews,
                'dates' => $dates,
                'computation' => $computation,
                'hotel' => $room['room'][0]['hotel'],
                'minPrice' => $room['minPrice'],
                'minMasayaPoints' => $room['minMasayaPoints'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
