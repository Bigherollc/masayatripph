<?php

namespace App\Http\Controllers;

use App\Http\Requests\TermsAndConditionsRequest;
use App\Models\ActionHistory;
use App\Models\TermsAndConditions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TermsAndConditionsController extends Controller
{
    public function fetchTermsAndConditions()
    {
        try {
            $termsAndConditions = TermsAndConditions::where('status', 1)->first();

            return response()->json(['message' => 'success', 'termsAndConditions' => $termsAndConditions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function saveTermsAndConditions(TermsAndConditionsRequest $request)
    {
        try {
            DB::beginTransaction();
            $termsAndConditions = TermsAndConditions::where('hotelId', $request->input('hotelId'))->first();
            if($termsAndConditions != null)
            {
                $termsAndConditions->hotelId = $request->input('hotelId');
                $termsAndConditions->title = $request->input('title');
                $termsAndConditions->termsAndConditions = $request->input('termsAndConditions');
                $termsAndConditions->status = 1;
                $termsAndConditions->save();

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Update Terms and Conditions",
                    'description' => "Updated Terms and Conditions",
                ]);
                $message = "General Terms and Conditions Updated!";
            }
            else
            {
                TermsAndConditions::create([
                    'hotelId' => $request->input('hotelId'),
                    'title' => $request->input('title'),
                    'termsAndConditions' => $request->input('termsAndConditions'),
                    'status' => 1
                ]);

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Add Terms and Conditions",
                    'description' => "Added Terms and Conditions",
                ]);
                $message = "General Terms and Conditions Created!";
            }
            DB::commit();

            return response()->json(['message' => $message],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelTermsAndConditions($hotelId)
    {
        try {
            $termsAndConditions = TermsAndConditions::where('hotelId', $hotelId)->first();

            return response()->json(['message' => 'success', 'termsAndConditions' => $termsAndConditions],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
