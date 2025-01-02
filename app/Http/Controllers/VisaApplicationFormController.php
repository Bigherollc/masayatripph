<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisaApplicationFormRequest;
use App\Models\VisaApplicationForm;
use Illuminate\Http\Request;

class VisaApplicationFormController extends Controller
{
    public function storeVisaApplicationForm(VisaApplicationFormRequest $request, $id)
    {
        try {
            for($x=0; $x<count($request->input('applicationForm')); $x++)
            {
                VisaApplicationForm::create([
                    'visaId' => $id,
                    'applicationForm' => $request->input('applicationForm')[$x]['form'],
                ]);
            }

            return "OK";
            // return response()->json(['visa' => 'Visa Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVisaApplicationForm(VisaApplicationFormRequest $request, $id)
    {
        try {
            foreach($request->input('applicationForm') as $form)
            {
                if($form['id'] != null)
                {
                    $applicationForm = VisaApplicationForm::find($form['id']);
                    $applicationForm->applicationForm = $form['form'];
                    $applicationForm->save();
                }
                else
                {
                    VisaApplicationForm::create([
                        'visaId' => $id,
                        'applicationForm' => $form['form'],
                    ]);
                }
            }

            return "OK";
            // return response()->json(['visa' => 'Visa Added!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteApplicationForm($id)
    {
        try {
            $applicationForm = VisaApplicationForm::find($id);
            $applicationForm->delete();
            
            return response()->json(['visa' => 'Visa Application Form Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
