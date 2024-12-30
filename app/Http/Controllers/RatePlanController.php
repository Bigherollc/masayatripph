<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatePlanRequest;
use App\Models\ActionHistory;
use App\Models\RatePlan;
use App\Models\RatePlanInclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatePlanController extends Controller
{
    public function fetchHotelRatePlans($hotelId)
    {
        try {
            $ratePlans = RatePlan::with('inclusion.amenity')->with('room.ratePlan')->whereHas('inclusion')->where('hotelId', $hotelId)->get();

            return response()->json(['message' => 'success', 'ratePlans' => $ratePlans],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchActiveRatePlans(Request $request, $hotelId)
    {
        try {
            $startDate = date('Y-m-d', strtotime($request->input('startDate')));
            $endDate = date('Y-m-d', strtotime($request->input('endDate')));
            $ratePlans = RatePlan::with('inclusion.amenity')
                                ->with('room.ratePlan')
                                ->whereHas('inclusion')
                                ->where('hotelId', $hotelId)
                                ->where('status', 1)
                                ->where(function($query){
                                    $query->orWhere('validFrom', '>=', date('Y-m-d'))
                                    ->orWhere('validUntil', '>=', date('Y-m-d'));
                                })
                                // ->where('validFrom', '>=', date('Y-m-d'))
                                // ->where('validUntil', '>=', date('Y-m-d'))
                                // ->where(function ($query) use ($startDate, $hotelId){
                                //     $query->where('validFrom', '<=', $startDate)
                                //         ->where('validUntil', '>=', $startDate)
                                //         ->where('hotelId', $hotelId)
                                //         ->where('status', 1);
                                // })
                                // ->orWhere(function  ($query) use ($endDate, $hotelId){
                                //     $query->where('validFrom', '<=', $endDate)
                                //     ->where('validUntil', '>=', $endDate)
                                //     ->where('hotelId', $hotelId)
                                //     ->where('status', 1);    
                                // })
                                // ->orWhere(function  ($query) use ($startDate, $endDate, $hotelId){
                                //     $query->where('validFrom', '>=', $startDate)
                                //     ->where('validUntil', '<=', $endDate)
                                //     ->where('hotelId', $hotelId)
                                //     ->where('status', 1);    
                                // })
                                ->orderBy('id', 'ASC')
                                ->get();

            return response()->json(['message' => 'success', 'ratePlans' => $ratePlans],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchObsoleteRatePlans(Request $request, $hotelId)
    {
        try {
            $ratePlans = RatePlan::with('inclusion.amenity')
                                ->with('room.ratePlan')
                                ->whereHas('inclusion')
                                ->where('hotelId', $hotelId)
                                ->where('validUntil', '<=', date('Y-m-d'))
                                ->orderBy('id', 'ASC')
                                ->get();

            return response()->json(['message' => 'success', 'ratePlans' => $ratePlans],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getRatePlan($id)
    {
        try {
            $ratePlan = RatePlan::with('inclusion.amenity')->where('id', $id)->first();

            return response()->json(['message' => 'success', 'ratePlan' => $ratePlan],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeRatePlan(RatePlanRequest $request, $hotelId)
    {
        try {
            DB::beginTransaction();
            $ratePlan = RatePlan::create([
                'planName' => $request->input('planName'),
                'validFrom' => $request->input('validFrom'),
                'validUntil' => $request->input('validUntil'),
                'hotelId' => $hotelId,
                'status' => 1
            ]);

            if(!empty($request->input('inclusions')))
            {
                for($j = 0; $j < count($request->input('inclusions')); $j++)
                {
                    RatePlanInclusion::create([
                        'ratePlanId' => $ratePlan->id,
                        'amenityId' => $request->input('inclusions')[$j],
                    ]);
                }
            }

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Rate Plan",
                'description' => "Added " . $request->input('planName') . " in Rate Plans",
            ]);

            DB::commit();
            return response()->json(['message' => 'Rate Plan Created!'],200);      

        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRatePlan(RatePlanRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $ratePlan = RatePlan::find($id);
            $checkerCounter = RatePlan::where(['planName' => $request->input('planName'), 'hotelId' => $ratePlan->hotelId])->where('validUntil', '>=', date('Y-m-d'))->where('id', '!=', $id)->count();
            if($checkerCounter > 0)
            {
                return response()->json(['success' => false, 'message' => 'Error', 'errors' => ["planName" => ["The plan name's has already been taken."]]]);
            }

            $ratePlan = RatePlan::find($id);
            $ratePlan->planName = $request->input('planName');
            $ratePlan->validFrom = $request->input('validFrom');
            $ratePlan->validUntil = $request->input('validUntil');
            $ratePlan->save();
            
            RatePlanInclusion::where('ratePlanId', $id)->delete();
            if(!empty($request->input('inclusions')))
            {
                for($j = 0; $j < count($request->input('inclusions')); $j++)
                {
                    RatePlanInclusion::create([
                        'ratePlanId' => $ratePlan->id,
                        'amenityId' => $request->input('inclusions')[$j],
                    ]);
                }
            }

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Upate Rate Plan",
                'description' => "Update " . $request->input('planName') . " in Rate Plans",
            ]);

            DB::commit();
            return response()->json(['message' => 'Rate Plan Updated!'],200);      

        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteRatePlan($id) {
        try {
            DB::beginTransaction();
            $ratePlan = RatePlan::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => "Delete Rate Plan",
                'description' => "Delete " . $ratePlan->planName . " in Rate Plans",
            ]);
            RatePlanInclusion::where('ratePlanId', $id)->delete();
            $ratePlan->delete();

            DB::commit();
            return response()->json(['message' => 'Rate Plan Deleted!'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
