<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionHistoryRequest;
use App\Http\Requests\VisaApplicantTypeRequest;
use App\Models\VisaApplicantType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisaApplicantTypeController extends Controller
{
    public $actionHistoryRequest;
    public $actionHistory;

    public function __construct()
    {
        $this->actionHistoryRequest = new ActionHistoryRequest();
        $this->actionHistory = new ActionHistoryController();
    }
    
    public function getVisaApplicantType()
    {
        try {
            $applicantTypes = VisaApplicantType::get();
            return response()->json(['applicantTypes' => $applicantTypes],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getVisaApplicantTypeDetails($id)
    {
        try {
            $applicantType = VisaApplicantType::find($id);
            return response()->json(['applicantType' => $applicantType],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVisaApplicantType(VisaApplicantTypeRequest $request)
    {
        try {
            DB::beginTransaction();

            VisaApplicantType::create([
                'applicantType' => $request->input('applicantType'),
            ]);

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Add Visa Applicant Type',
                'description' => 'Added '. $request->input('applicantType').' to Visa Applicant Types'
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if($actionHistory->message == 'Error'){ return $actionHistory; }
            
            DB::commit();
            return response()->json(['message' => 'Visa Applicant Type Added!'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVisaApplicantType(VisaApplicantTypeRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $applicantType = VisaApplicantType::find($id);
            $applicantType->applicantType = $request->input('applicantType');
            $applicantType->save();

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Update Visa Applicant Type',
                'description' => 'Update '. $applicantType->applicantType.' to '.$request->input('applicantType')
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if($actionHistory->message == 'Error'){ return $actionHistory; }

            DB::commit();
            return response()->json(['message' => 'Visa Applicant Type Updated!'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
