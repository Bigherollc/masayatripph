<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisaRequirementRequest;
use App\Models\VisaRequirement;
use Illuminate\Http\Request;

class VisaRequirementController extends Controller
{
    public function storeVisaRequirement(VisaRequirementRequest $request, $id)
    {
        try {
            
            VisaRequirement::create([
                'visaId' => $id,
                'applicantTypeId' => $request->input('applicantTypeId'),
                'requirement' => $request->input('requirement'),
            ]);

            return "OK";
            // return response()->json(['visa' => 'Visa Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVisaRequirement(VisaRequirementRequest $request, $id)
    {
        try {
            $requirement = VisaRequirement::where('visaId', $id)->first();
            $requirement->applicantTypeId = $request->input('applicantTypeId');
            $requirement->requirement = $request->input('requirement');
            $requirement->save();

            return "OK";
            // return response()->json(['visa' => 'Visa Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
