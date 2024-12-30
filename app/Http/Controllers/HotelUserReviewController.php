<?php

namespace App\Http\Controllers;

use App\Http\Requests\HotelUserReviewRequest;
use App\Models\ActionHistory;
use App\Models\Hotel;
use App\Models\HotelUserReviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HotelUserReviewController extends Controller
{
    public function getAllReviews(Request $request) {
        try {

            if($request->input('hotelId') > 0 && $request->input('hotelId') != 'All')
            {
                $hotelUserReviews = HotelUserReviews::where('hotelId', $request->get('hotelId'))->with('user.hotelUserReview')->with('hotel.hotelUserReview')->get();
            }
            else 
            {
                $hotelUserReviews = HotelUserReviews::with('user.hotelUserReview')->with('hotel.hotelUserReview')->get();
            }

            return response()->json(['message' => 'success', 'hotelUserReviews' => $hotelUserReviews], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function reviewsByHotelId($hotelId) {
        try {
            $hotelUserReviews = HotelUserReviews::where('hotelId', $hotelId)->with('user.hotelUserReview')->with('hotel.hotelUserReview')->get();

            return response()->json(['message' => 'success', 'hotelUserReviews' => $hotelUserReviews], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function storeHotelUserReview(HotelUserReviewRequest $request) {
        try {   
            $hotelUserReview = new HotelUserReviews([
                'hotelId' => $request->input('hotelId'),
                'roomTypeId' => $request->input('roomTypeId'),
                'userId' => $request->input('userId'),
                'review' => $request->input('reviews'),
                'cleanliness' => $request->input('cleanliness'),
                'facilities' => $request->input('facilities'),
                'valueForMoney' => $request->input('valueForMoney'),
                'service' => $request->input('service'),
                'location' => $request->input('location'),
            ]);

            $hotelUserReview->save();

            $hotel = Hotel::find($hotelUserReview->hotelId);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Hotel User Review",
                'description' => "Added " . $hotel->hotelName . " in Hotel User Reviews",
            ]);

            return response()->json(['message' => 'User Review Created!', 'id' => $hotelUserReview->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateHotelUserReview(HotelUserReviewRequest $request, $id) 
    {
        try {
            $hotelUserReview = HotelUserReviews::find($id);
            $hotelUserReview->hotelId = $request->input('hotelId');
            $hotelUserReview->userId = $request->input('userId');
            $hotelUserReview->review = $request->input('reviews');
            $hotelUserReview->cleanliness = $request->input('cleanliness');
            $hotelUserReview->facilities = $request->input('facilities');
            $hotelUserReview->valueForMoney = $request->input('valueForMoney');
            $hotelUserReview->service = $request->input('service');
            $hotelUserReview->location = $request->input('location');

            $hotelUserReview->save();
            $hotel = Hotel::find($hotelUserReview->hotelId);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Hotel User Review",
                'description' => "Updated " . $hotel->hotelName . " in Hotel User Reviews",
            ]);

            return response()->json(['message' => 'User Review Updated!', 'id' => $hotelUserReview->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function approveHotelUserReview($id)
    {
        try {
            $hotelUserReview = HotelUserReviews::find($id);
            $hotelUserReview->status = true;
            $hotelUserReview->save();
            $hotel = Hotel::find($hotelUserReview->hotelId);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Approve Hotel User Review",
                'description' => "Approved " . $hotel->hotelName . " in Hotel User Reviews",
            ]);

            return response()->json(['message' => 'Hotel User Review Approved', 'id' => $hotelUserReview->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function unapproveHotelUserReview($id)
    {
        try {
            $hotelUserReview = HotelUserReviews::find($id);
            $hotelUserReview->status = false;
            $hotelUserReview->save();
            $hotel = Hotel::find($hotelUserReview->hotelId);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Unapprove Hotel User Review",
                'description' => "Unapproved " . $hotel->hotelName . " in Hotel User Reviews",
            ]);

            return response()->json(['message' => 'Hotel User Review UnApproved', 'id' => $hotelUserReview->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelUserReviews($id)
    {
        try {
            $hotelUserReview = HotelUserReviews::where('id', $id)->with('user.hotelUserReview')->first();

            return response()->json(['message' => 'success', 'hotelUserReviews' => $hotelUserReview], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getUserDetails()
    {
        try {
            $user = Auth::user();

            return response()->json(['message' => 'success', 'user' => $user], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function filterByHotel(Request $request)
    {
        try {
            $hotelUserReviews = HotelUserReviews::where('hotelId', $request->get('hotelId'))->with('user.hotelUserReview')->with('hotel.hotelUserReview')->get();

            return response()->json(['message' => 'success', 'hotelUserReviews' => $hotelUserReviews], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function getHotelReviews($id)
    {
        try {
            $hotelUserReviews = HotelUserReviews::where('hotelId', $id)
                            ->with('user.hotelUserReview')
                            ->with('hotel.hotelUserReview')
                            ->where('status', 1)
                            ->select('*')
                            ->addSelect(DB::raw('cleanliness + facilities + valueForMoney + service + location as userRating'))
                            ->orderBy('userRating', 'DESC')
                            ->get();

            $roomReviews = HotelUserReviews::where('hotelId', $id)
                            ->where('status', 1)
                            ->groupBy('roomTypeId')
                            ->select(DB::raw('((cleanliness + facilities + valueForMoney + service + location)/5) as userRating, roomTypeId'))
                            ->get();
                            
            for($x = 0; $x < count($hotelUserReviews); $x++)
            {
                $sum = $hotelUserReviews[$x]['cleanliness'] +  $hotelUserReviews[$x]['facilities'] +  $hotelUserReviews[$x]['valueForMoney'] +  $hotelUserReviews[$x]['service'] +  $hotelUserReviews[$x]['location'];
                $hotelUserReviews[$x]['average'] = $sum / 5;
            }
                            
            $reviews = HotelUserReviews::where('hotelId', $id)->where('status', 1)
                        ->select(DB::raw('AVG(cleanliness) as cleanliness'), 
                                DB::raw('AVG(facilities) as facilities'),
                                DB::raw('AVG(valueForMoney) as valueForMoney'),
                                DB::raw('AVG(service) as service'),
                                DB::raw('AVG(location) as location'))->get();
            $average = ($reviews[0]['cleanliness'] + $reviews[0]['facilities'] + $reviews[0]['valueForMoney'] + $reviews[0]['service'] + $reviews[0]['location']) / 5;
            return response()->json(['message' => 'success', 'hotelUserReviews' => $hotelUserReviews, 'reviews' => $reviews, 'average' => $average, 'roomReviews' => $roomReviews], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function getRoomReviews($id)
    {
        try {
            $hotelUserReviews = HotelUserReviews::where('roomTypeId', $id)
                            ->with('user.hotelUserReview')
                            ->with('hotel.hotelUserReview')
                            ->where('status', 1)
                            ->select('*')
                            ->addSelect(DB::raw('cleanliness + facilities + valueForMoney + service + location as userRating'))
                            ->orderBy('userRating', 'DESC')
                            ->get();

            // $roomReviews = HotelUserReviews::where('roomTypeId', $id)
            //                 ->select(DB::raw('((cleanliness + facilities + valueForMoney + service + location)/5) as userRating, roomTypeId'))
            //                 ->get();
                            
            for($x = 0; $x < count($hotelUserReviews); $x++)
            {
                $sum = $hotelUserReviews[$x]['cleanliness'] +  $hotelUserReviews[$x]['facilities'] +  $hotelUserReviews[$x]['valueForMoney'] +  $hotelUserReviews[$x]['service'] +  $hotelUserReviews[$x]['location'];
                $hotelUserReviews[$x]['average'] = $sum / 5;
            }
                            
            $reviews = HotelUserReviews::where('roomTypeId', $id)->where('status', 1)
                        ->select(DB::raw('AVG(cleanliness) as cleanliness'), 
                                DB::raw('AVG(facilities) as facilities'),
                                DB::raw('AVG(valueForMoney) as valueForMoney'),
                                DB::raw('AVG(service) as service'),
                                DB::raw('AVG(location) as location'))->get();
            $average = ($reviews[0]['cleanliness'] + $reviews[0]['facilities'] + $reviews[0]['valueForMoney'] + $reviews[0]['service'] + $reviews[0]['location']) / 5;
            return response()->json(['message' => 'success', 'hotelUserReviews' => $hotelUserReviews, 'reviews' => $reviews, 'average' => $average], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
