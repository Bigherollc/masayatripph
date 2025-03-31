<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancellationPolicyRequest;
use App\Http\Requests\HotelContactPersonRequest;
use App\Http\Requests\HotelRequest;
use App\Http\Requests\TermsAndConditionsRequest;
use App\Models\ActionHistory;
use App\Models\FacilityCategory;
use App\Models\Hotel;
use App\Models\HotelFacility;
use App\Models\HotelImage;
use App\Models\Room;
use App\Models\UserRole;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\VoucherHighlight;
use App\Models\VoucherImage;
use App\Services\HotelServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HotelController extends Controller
{
    public function getRooms(Request $request, $id)
    {
        $rooms = Room::where('hotelId',$id)->get();
        return $rooms;
    }
    public function fetchAllHotel()
    {
        try {
            $hotels = Hotel::with('contactPerson.hotel')->with('hotelFacility.facility')->get();

            return response()->json(['message' => 'success', 'hotels' => $hotels], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllHotelByProperty($id, Request $request)
    {
        try {
            $hotels = Hotel::with('contactPerson.hotel')->with('propertyType')->with('hotelFacility.facility');
            if ($id != null) {
                $hotels = $hotels->where('propertyTypeId', $id);
            }

            $hotels = $hotels->get();

            if ($request->wantsJson()) {
                return response()->json(['message' => 'success', 'hotels' => $hotels], 200);
            } else {
                return $hotels;
            }

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeHotel(HotelRequest $request,
        HotelServices $hotelServices,
        HotelContactPersonRequest $hotelContactPersonRequest,
        CancellationPolicyRequest $cancellationPolicyRequest,
        TermsAndConditionsRequest $termsAndConditionsRequest)
    {
        try {
            DB::beginTransaction();
            $hotel = new Hotel([
                'propertyTypeId' => $request->input('propertyTypeId'),
                'hotelName' => $request->input('hotelName'),
                'contactNumber' => $request->input('contactNumber'),
                'email' => $request->input('email'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'starRating' => $request->input('starRating'),
                'contractExpiration' => $request->input('contractExpiration'),
                'contract' => $request->input('contract'),
                'minimumRate' => $request->input('minimumRate'),
                'description' => $request->input('description'),
                'status' => 1,
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'checkIn' => $request->input('checkIn'),
                'checkOut' => $request->input('checkOut'),
            ]);
            $hotel->save();

            for ($i = 0; $i < count($request->input('imagePath')); $i++) {
                $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                $hotelImage = new HotelImage([
                    'hotelId' => $hotel->id,
                    'imagePath' => $request->input('imagePath')[$i],
                    'isPrimary' => $isPrimary,
                ]);

                $hotelImage->save();
            }

            if (! empty($request->input('hotelFacility'))) {
                for ($j = 0; $j < count($request->input('hotelFacility')); $j++) {
                    $hotelFacility = new HotelFacility([
                        'hotelId' => $hotel->id,
                        'facilityId' => $request->input('hotelFacility')[$j],
                    ]);

                    $hotelFacility->save();
                }
            }

            if (! empty($request->input('isHighlight'))) {
                for ($k = 0; $k < count($request->input('isHighlight')); $k++) {
                    $highlight = HotelFacility::where('facilityId', $request->input('isHighlight')[$k])->where('hotelId', $hotel->id)->first();
                    $highlight->isHighlight = 1;
                    $highlight->save();
                }
            }

            $hotelContactPerson = $hotelServices->storeContact($hotelContactPersonRequest, $hotel->id);
            $cancellationPolicy = $hotelServices->saveCancellationPolicy($cancellationPolicyRequest, $hotel->id);
            $termsAndConditions = $hotelServices->saveTermsAndConditions($termsAndConditionsRequest, $hotel->id);

            if ($hotelContactPerson != 'OK') {
                return $hotelContactPerson;
            }

            if ($cancellationPolicy != 'OK') {
                return $cancellationPolicy;
            }

            if ($termsAndConditions != 'OK') {
                return $termsAndConditions;
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Hotel',
                'description' => 'Added '.$request->input('hotelName').' in Hotels',
            ]);

            DB::commit();

            return response()->json(['message' => 'Hotel Created!', 'id' => $hotel->id], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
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

            return response()->json(['message' => 'success', 'hotel' => $hotel], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateHotel(HotelRequest $request, HotelServices $hotelServices, HotelContactPersonRequest $hotelContactPersonRequest, CancellationPolicyRequest $cancellationPolicyRequest, TermsAndConditionsRequest $termsAndConditionsRequest, $id)
    {
        try {
            DB::beginTransaction();
            $hotel = Hotel::find($id);
            $hotel->propertyTypeId = $request->input('propertyTypeId');
            $hotel->hotelName = $request->input('hotelName');
            // $hotel->contactPerson = $request->input('contactPerson');
            $hotel->contactNumber = $request->input('contactNumber');
            $hotel->email = $request->input('email');
            $hotel->address = $request->input('address');
            $hotel->city = $request->input('city');
            $hotel->country = $request->input('country');
            $hotel->status = $request->input('status');
            $hotel->starRating = $request->input('starRating');
            $hotel->contractExpiration = $request->input('contractExpiration');
            $hotel->contract = $request->input('contract');
            $hotel->minimumRate = $request->input('minimumRate');
            $hotel->description = $request->input('description');
            $hotel->latitude = $request->input('latitude');
            $hotel->longitude = $request->input('longitude');
            $hotel->checkIn = $request->input('checkIn');
            $hotel->checkOut = $request->input('checkOut');
            $hotel->save();

            if ($request->input('newImageUpload')) {
                for ($i = 0; $i < count($request->input('imagePath')); $i++) {
                    $hotelImage = new HotelImage([
                        'hotelId' => $id,
                        'imagePath' => $request->input('imagePath')[$i],
                        'isPrimary' => 0,
                    ]);

                    $hotelImage->save();
                }
            }

            $hotelImages = HotelImage::where('hotelId', $id)->get();
            $ctr = 0;
            foreach ($hotelImages as $image) {
                if ($request->input('toDelete')[$ctr] == 1) {
                    $this->deleteImage($image->id);
                } else {
                    $isPrimary = $request->input('primaryImageIndex') == $ctr ? 1 : 0;
                    $image->isPrimary = $isPrimary;
                    $image->save();
                }
                $ctr++;
            }

            HotelFacility::where('hotelId', $id)->delete();
            if (! empty($request->input('hotelFacility'))) {
                for ($j = 0; $j < count($request->input('hotelFacility')); $j++) {
                    $hotelFacility = new HotelFacility([
                        'hotelId' => $hotel->id,
                        'facilityId' => $request->input('hotelFacility')[$j],
                    ]);

                    $hotelFacility->save();
                }
            }

            if (! empty($request->input('isHighlight'))) {
                for ($k = 0; $k < count($request->input('isHighlight')); $k++) {
                    $highlight = HotelFacility::where('facilityId', $request->input('isHighlight')[$k])->where('hotelId', $hotel->id)->first();
                    $highlight->isHighlight = 1;
                    $highlight->save();
                }
            }

            $hotelContactPerson = $hotelServices->updateContactPerson($hotelContactPersonRequest, $hotel->id);
            $cancellationPolicy = $hotelServices->saveCancellationPolicy($cancellationPolicyRequest, $hotel->id);
            $termsAndConditions = $hotelServices->saveTermsAndConditions($termsAndConditionsRequest, $hotel->id);

            if ($hotelContactPerson != 'OK') {
                return $hotelContactPerson;
            }

            if ($cancellationPolicy != 'OK') {
                return $cancellationPolicy;
            }

            if ($termsAndConditions != 'OK') {
                return $termsAndConditions;
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Hotel',
                'description' => 'Updated '.$request->input('hotelName').' in Hotels',
            ]);

            DB::commit();

            return response()->json(['message' => 'Hotel Updated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteHotel($id)
    {
        try {
            $userRole = UserRole::where('hotelId', $id)->get(['id']);
            $voucherCategory = VoucherCategory::where('hotelId', $id)->get(['id']);
            $voucher = Voucher::where('hotelId', $id)->get(['id']);
            $voucherHighlight = VoucherHighlight::whereIn('voucherId', $voucher)->get(['id']);
            $voucherImage = VoucherImage::whereIn('voucherId', $voucher)->get(['id']);

            UserRole::destroy($userRole);
            VoucherImage::destroy($voucherImage);
            VoucherHighlight::destroy($voucherHighlight);
            Voucher::destroy($voucher);
            VoucherCategory::destroy($voucherCategory);

            $hotel = Hotel::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Hotel',
                'description' => 'Deleted '.$hotel->hotelName.' in Hotels',
            ]);

            $hotel->delete();

            return response()->json(['message' => 'Hotel Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateHotel($id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->status = 0;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Deactivate Hotel',
                'description' => 'Deactivated '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'Hotel Deactivated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateHotel($id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->status = 1;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Activate Hotel',
                'description' => 'Activated '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'Hotel Activated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelName()
    {
        try {
            $hotelName = Hotel::where('id', Auth::user()->userRole[0]->hotelId)->first()->hotelName;

            return response()->json(['message' => 'success', 'hotelName' => $hotelName], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewHotel()
    {
        try {
            $hotelTotalCount = Hotel::count();
            $hotelNewCount = Hotel::where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->where('created_at', '<=', date('Y-m-d 23:59:59'))->count();

            $hotelMonthlyTotalCount = [];
            $hotelMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for ($i = 1; $i <= $currentMonth; $i++) {
                $indexPadded = sprintf('%02d', $i);
                $hotelMonthlyNewCount[$i - 1] = Hotel::whereYear('created_at', date('Y'))->whereMonth('created_at', $indexPadded)->count();
                $hotelMonthlyTotalCount[$i - 1] = Hotel::where('created_at', '<=', date('Y-'.$indexPadded.'-t'))->count();
                $months[$i - 1] = date('M', mktime(0, 0, 0, $indexPadded, 10));
            }

            return response()->json([
                'message' => 'success',
                'hotelTotalCount' => $hotelTotalCount,
                'hotelNewCount' => $hotelNewCount,
                'hotelMonthlyTotalCount' => $hotelMonthlyTotalCount,
                'hotelMonthlyNewCount' => $hotelMonthlyNewCount,
                'months' => $months,

            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function searchHotelByName(Request $request)
    {
        try {
            $hotel = Hotel::where('hotelName', $request->input('hotelName'))->first();

            return response()->json(['id' => $hotel->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function search(Request $request)
    {
        try {

            if (! empty($request->input('destination')) || ! empty($request->input('dates'))) { // from search
                if (strpos($request->input('dates'), 'to')) {
                    $dates = explode('to', $request->input('dates'));
                    $startDate = date('Y-m-d', strtotime($dates[0]));
                    $endDate = date('Y-m-d', strtotime($dates[1]));
                } else {
                    $startDate = date('Y-m-d', strtotime($request->input('dates')));
                    $endDate = date('Y-m-d', strtotime($request->input('dates')));
                }
                // $numbers = explode(',', $request->input('others'));
                $noOfAdult = 1;
                $noOfRooms = 1;

                $destination = $request->input('destination');
                $query = Hotel::whereHas('room.ratePlan')->whereHas('room', function ($q) use ($startDate, $endDate) {
                    $q->where('status', 1)
                        ->where('date', '>=', $startDate)
                        ->where('date', '<=', $endDate)
                        ->where('availability', '>', 0)
                        ->where('sellingPrice', '>', 0)
                        ->where('masayaPoints', '>', 0)
                        ->whereHas('ratePlan', function ($subQuery) {
                            $subQuery->where('status', 1);
                        })
                        ->whereHas('roomType', function ($subQuery) {
                            $subQuery->where('status', 1);
                        });
                })
                    ->whereHas('roomType')
                    ->where('contractExpiration', '>=', date('Y-m-d'))
                    ->where('status', 1)
                    ->with(['room' => function ($q) use ($startDate, $endDate) {
                        $q->where('date', '>=', $startDate)
                            ->where('date', '<=', $endDate)
                            ->where('status', 1)
                            ->where('availability', '>', 0)
                            ->where('masayaPoints', '>', 0)
                            ->whereHas('ratePlan', function ($subQuery) {
                                $subQuery->where('status', 1);
                            })
                            ->whereHas('roomType', function ($subQuery) {
                                $subQuery->where('status', 1);
                            })
                            ->where('sellingPrice', '>', 0)
                            ->select('hotelId', DB::raw('MIN(masayaPoints) as masayaPoints'), DB::raw('MIN(sellingPrice) as minPrice'))
                            ->groupBy('hotelId'); // Group by hotelId to get one price per hotel
                    }])->with('hotelImage', function ($q) {
                        $q->where('isPrimary', 1);
                    });

                if (! empty($destination)) {
                    $query = $query->where(function ($query) use ($destination) {
                        $query->orWhere('hotelName', 'LIKE', '%'.$destination.'%')
                            ->orWhere('city', 'LIKE', '%'.$destination.'%')
                            ->orWhere('country', 'LIKE', '%'.$destination.'%');
                    });
                }
            } else {
                $startDate = date('Y-m-d');
                $endDate = date('Y-m-d');
                $noOfRooms = 0;

                $query = Hotel::whereHas('room.ratePlan')->whereHas('room', function ($q) use ($startDate) {
                    $q->where('status', 1)
                        ->where('date', '>=', $startDate)
                        ->where('availability', '>', 0)
                        ->where('sellingPrice', '>', 0)
                        ->where('masayaPoints', '>', 0)
                        ->whereHas('ratePlan', function ($subQuery) {
                            $subQuery->where('status', 1);
                        })
                        ->whereHas('roomType', function ($subQuery) {
                            $subQuery->where('status', 1);
                        });
                })->whereHas('roomType')
                    ->where('status', 1)
                    ->where('contractExpiration', '>=', date('Y-m-d'))
                    ->with(['room' => function ($q) use ($startDate) {
                        $q->where('date', '>=', $startDate)
                            ->where('status', 1)
                            ->where('availability', '>', 0)
                            ->where('masayaPoints', '>', 0)
                            ->whereHas('ratePlan', function ($subQuery) {
                                $subQuery->where('status', 1);
                            })
                            ->whereHas('roomType', function ($subQuery) {
                                $subQuery->where('status', 1);
                            })
                            ->where('sellingPrice', '>', 0)
                            ->select('hotelId', DB::raw('MIN(masayaPoints) as masayaPoints'), DB::raw('MIN(sellingPrice) as minPrice'))
                            ->groupBy('hotelId'); // Group by hotelId to get one price per hotel
                    }])->with('hotelImage', function ($q) {
                        $q->where('isPrimary', 1);
                    });
            }

            if ($request->input('facilityIds') != null) {
                $query = $query->whereHas('hotelFacility', function ($q) use ($request) {
                    $q->whereIn('facilityId', $request->input('facilityIds'));
                });
            }

            if ($request->input('rating') != null && is_array($request->input('rating'))) {
                $ratings = array_map('intval', $request->input('rating'));
                if (is_array($ratings)) {
                    $intArray = array_map('intval', $ratings);
                    $query->whereIn('starRating', $intArray);
                }
            }

            if ($request->input('propertyTypeIds') != null) {
                $query = $query->where(function ($q) use ($request) {
                    $q->whereIn('propertyTypeId', $request->input('propertyTypeIds'));
                });
            }

            $hotelId = $query->get()->pluck('id');
            $hotelsCount = count($hotelId);

            // if($startDate != $endDate){
            //     $hotels = $query->with(['room' => function($q) use ($startDate, $endDate) {
            //         $q->where('date', '>=', $startDate)
            //           ->where('date', '<=', $endDate)
            //           ->where('status', 1)
            //           ->where('availability', '>', 0)
            //           ->where('masayaPoints', '>', 0)
            //           ->whereHas('ratePlan', function($subQuery){
            //                 $subQuery->where('status', 1);
            //             })
            //             ->whereHas('roomType', function($subQuery){
            //                 $subQuery->where('status', 1);
            //             })
            //           ->where('sellingPrice', '>', 0)
            //           ->select('hotelId', DB::raw('MIN(masayaPoints) as masayaPoints'), DB::raw('MIN(sellingPrice) as minPrice'))
            //           ->groupBy('hotelId'); // Group by hotelId to get one price per hotel
            //     }])->with('hotelImage', function($q){
            //         $q->where('isPrimary', 1);
            //     });
            // } else {
            //     $hotels = $query->with(['room' => function($q) use ($startDate) {
            //         $q->where('date', '>=', $startDate)
            //         ->where('status', 1)
            //         ->where('availability', '>', 0)
            //         ->where('masayaPoints', '>', 0)
            //         ->whereHas('ratePlan', function($subQuery){
            //                 $subQuery->where('status', 1);
            //             })
            //             ->whereHas('roomType', function($subQuery){
            //                 $subQuery->where('status', 1);
            //             })
            //         ->where('sellingPrice', '>', 0)
            //         ->select('hotelId', DB::raw('MIN(masayaPoints) as masayaPoints'), DB::raw('MIN(sellingPrice) as minPrice'))
            //         ->groupBy('hotelId'); // Group by hotelId to get one price per hotel
            //     }])->with('hotelImage', function($q){
            //         $q->where('isPrimary', 1);
            //     });
            // }

            $facilityCount = HotelFacility::select('facilityId', DB::raw('COUNT(id) as count'))
                ->groupBy('facilityId')
                ->whereHas('hotel.room.roomType')
                ->whereIn('hotelId', $hotelId)->get();

            $propertyCount = Hotel::select('propertyTypeId', DB::raw('COUNT(id) as count'))
                ->groupBy('propertyTypeId')
                ->whereHas('room.roomType')
                ->whereIn('id', $hotelId)
                ->get();

            if ($request->input('sortBy') != null) {
                $sort = explode('|', $request->input('sortBy'));
                if ($sort[0] == 'rating') {
                    if ($sort[1] == 'asc') {
                        $query = $query->orderBy('starRating');
                    } else {
                        $query = $query->orderByDesc('starRating');
                    }
                } else {
                    if ($sort[1] == 'asc') {
                        $query = $query->orderBy('minPrice');
                    } else {
                        $query = $query->orderByDesc('minPrice');
                    }
                }
            }

            $hotelsCount = $query->get()->count();
            $hotels = $query->paginate(12);

            return response()->json(['hotels' => $hotels, 'hotelId' => $hotelId, 'hotelsCount' => $hotelsCount, 'facilityCount' => $facilityCount, 'propertyCount' => $propertyCount], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function uploadContract(Request $request, $id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->status = 1;
            $hotel->contract = $request->input('contract');
            $hotel->contractExpiration = $request->input('contractExpiration');
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Hotel Contract Uploaded',
                'description' => $hotel->hotelName.' Contract Uploaded in Hotels',
            ]);

            return response()->json(['message' => 'Hotel Contract Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelDetails($id, Request $request)
    {
        try {

            $hotel = Hotel::with('hotelFacility.facility.category')->with('hotelFacility', function ($query) {
                $query->orderBy('isHighlight', 'DESC');
            })
                ->with('roomType.roomImage')
                ->with('cancellation')
                ->with('termsAndConditions')
                ->with('hotelImage', function ($query) {
                    $query->orderBy('isPrimary', 'DESC');
                })
                ->where('id', $id)->first();

            $rooms = Room::where('hotelId', $id)
                ->whereHas('ratePlan', function ($query) {
                    $query->where('status', 1);
                })
                ->whereHas('roomType', function ($query) {
                    $query->where('status', 1);
                })
                ->with('ratePlan.inclusion.amenity')
                ->with('discountRate')
                ->whereHas('roomType.roomImage')
                ->with('roomType.roomImage', function ($query) {
                    $query->orderBy('isPrimary', 'DESC');
                })
                ->groupBy('roomTypeId', 'ratePlanId')
                ->select('*', DB::raw('MIN(sellingPrice) as price'), DB::raw('MIN(masayaPoints) as masayaPoints'))
                ->where('status', 1)
                // ->where('date', '>=', date('Y-m-d'))
                ->where('availability', '>', 0)
                ->where('sellingPrice', '>', 0)
                ->where('masayaPoints', '>', 0)
                ->orderBy('price');

            if (strpos($request->input('dates'), 'to')) {
                $dates = explode('to', $request->input('dates'));
                $startDate = date('Y-m-d', strtotime($dates[0]));
                $endDate = date('Y-m-d', strtotime($dates[1]));

                $rooms = $rooms->whereDate('date', '>=', $startDate)->whereDate('date', '<=', $endDate);
            } else {
                if ($request->input('dates') != null) {
                    $searchDate = date('Y-m-d', strtotime($request->input('dates')));
                } else {
                    $searchDate = date('Y-m-d');
                }
                $rooms = $rooms->whereDate('date', '>=', $searchDate);
            }

            $rooms = $rooms->get();
            // $rooms = Room::whereHas('ratePlan')->groupBy('ratePlanId')->get();

            $categories = FacilityCategory::whereHas('facility.hotelFacility', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })->get();

            if ($request->input('sortBy') != null) {
                $sort = explode('|', $request->input('sortBy'));
                if ($sort[1] == 'asc') {
                    $rooms = $rooms->sortBy('price');
                } else {
                    $rooms = $rooms->sortByDesc('price');
                }

            }

            return response()->json(['message' => 'success', 'hotel' => $hotel, 'rooms' => $rooms, 'categories' => $categories], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function featureHotels(Request $request)
    {
        try {

            for ($x = 0; $x < count($request->input('id')); $x++) {
                $count = Hotel::where('isFeatured', 1)->get()->count();
                $hotel = Hotel::find($request->input('id')[$x]);
                if ($count < 5) {
                    $hotel->isFeatured = 1;
                    $hotel->save();

                    ActionHistory::create([
                        'userId' => auth()->id(),
                        'action' => 'Feature Hotel',
                        'description' => 'Featured '.$hotel->hotelName.' in Hotels',
                    ]);
                } else {

                    return response()->json(['message' => 'Error', 'errors' => ['featuredHotel' => ['You have reached the maximum number of featured hotels. The '.$hotel->hotelName.' was not added to featured hotels.']]], 200);
                }
            }

            return response()->json(['message' => 'Hotels Featured!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addFeature($id)
    {
        try {
//            $count = Hotel::where('isFeatured', 1)->get()->count();
            $hotel = Hotel::find($id);

            $hotel->isFeatured = 1;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Feature Hotel',
                'description' => 'Featured '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'The '.$hotel->hotelName.' has been added to Featured Hotels!'], 200);
//            if ($count < 5) {
//
//            } else {
//
//                return response()->json(['message' => 'Error', 'errors' => ['featuredHotel' => ['You have reached the maximum number of featured hotels. The '.$hotel->hotelName.' was not added to featured hotels.']]], 200);
//            }

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function removeFeature($id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->isFeatured = 0;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Remove Feature Hotel',
                'description' => 'Remove  sFeatured '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'The '.$hotel->hotelName.' has been removed from Featured Hotels!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getAllFeaturedHotels(Request $request)
    {
        try {
            $query = Hotel::where('status', 1)
                ->where('contractExpiration', '>', date('Y-m-d'))
                ->where('isFeatured', 1)
                ->whereHas('room.ratePlan')
                ->whereHas('room', function ($query) {
                    $query->where('status', 1)
                        ->where('date', '>=', date('Y-m-d'))
                        ->where('availability', '>', 0);
                })
                ->whereHas('roomType')
                ->with('hotelImage', function ($query) {
                    $query->where('isPrimary', 1);
                });

            $hotelId = $query->get()->pluck('id');
            $hotels = $query->get();
            for ($x = 0; $x < count($hotelId); $x++) {
                $hotels[$x]['room'] = Room::whereHas('ratePlan', function ($query) {
                        $query->where('status', 1);
                    })
                    ->whereHas('roomType.roomImage')
                    ->with('roomType.roomImage', function ($query) {
                        $query->orderBy('isPrimary', 'DESC');
                    })
                    ->where('hotelId', $hotelId[$x])
                    ->where('date', '>=', date('Y-m-d'))
                    ->where('availability', '>', 0)
                    ->where('sellingPrice', '>', 0)
                    ->where('masayaPoints', '>', 0)
                    ->where('status', 1)
                    ->select(
                        '*', 
                        DB::raw('MIN(sellingPrice) as minPrice'), 
                        DB::raw('MIN(masayaPoints) as minMasayaPoints'),
                        DB::raw('MIN(availability) - IFNULL((
                            SELECT SUM(thd.count)
                            FROM transactionHotelDetails thd
                            WHERE thd.roomId = rooms.id
                            AND thd.checkIn <= "' . date('Y-m-d', strtotime('+1 day')) . '"
                            AND thd.checkOut > "' . date('Y-m-d') . '"
                        ), 0) as availableRooms')
                    )
                    ->groupBy('id') // Ensure correct grouping for aggregated columns
                    ->having('availability', '>=', 1)
                    ->get();
            }

            if ($request->wantsJson()) {
                return response()->json(['message' => 'success', 'hotels' => $hotels], 200);
            } else {
                return $hotels;
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelByCity()
    {
        try {
            $query = Hotel::where('status', 1)->where('contractExpiration', '>', date('Y-m-d'))
                ->whereHas('room', function ($query) {
                    $query->where('status', 1)->where('date', '>=', date('Y-m-d'))->where('availability', '>=', 0);
                })->whereHas('roomType')
                ->with('hotelImage', function ($query) {
                    $query->where('isPrimary', 1);
                })->groupBy('city');

            $cities = $query->get()->pluck('city');
            // $hotels = $query->get();
            $hotels = [];
            for ($x = 0; $x < count($cities); $x++) {
                $hotels[$x] = [];
                $city = $cities[$x];
                $hotels[$x] = Room::whereHas('roomType.roomImage')->with('roomType.roomImage', function ($query) {
                    $query->orderBy('isPrimary', 'DESC');
                })->with('hotel', function ($query) use ($city) {
                    $query->where('city', $city);
                })->with('hotel.hotelImage')
                    ->where('date', '>=', date('Y-m-d'))
                    ->where('availability', '>=', 0)
                    ->where('status', 1)
                    ->select('*', DB::raw('MIN(sellingPrice) as price'))->get();
            }

            return response()->json(['message' => 'success', 'hotels' => count($cities)], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteImage($id)
    {
        try {
            $hotelImage = HotelImage::find($id);
            Storage::delete($hotelImage->imagePath);
            $hotelImage->delete();

            return response()->json(['message' => 'Hotel Image Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function topPerformingHotels()
    {
        try {
            $hotels = Hotel::whereHas('room.transactionHotelDetail')->groupBy('id')->limit(5)->get();

            return response()->json(['message' => 'success', 'hotels' => $hotels], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
