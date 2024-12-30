<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisaStepRequest;
use App\Models\VisaStep;
use Illuminate\Http\Request;

class VisaStepController extends Controller
{
    public function storeVisaStep(VisaStepRequest $request, $id)
    {
        try {
            
            VisaStep::create([
                'visaId' => $id,
                'step' => $request->input('step'),
            ]);

            return "OK";
            // return response()->json(['visa' => 'Visa Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVisaStep(VisaStepRequest $request, $id)
    {
        try {
            
           $visaStep = VisaStep::where('visaId', $id)->first();
           $visaStep->step = $request->input('step');
           $visaStep->save();

            return "OK";
            // return response()->json(['visa' => 'Visa Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
