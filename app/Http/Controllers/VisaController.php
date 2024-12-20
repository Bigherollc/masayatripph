<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionHistoryRequest;
use App\Http\Requests\VisaApplicationFormRequest;
use App\Http\Requests\VisaRequirementRequest;
use App\Http\Requests\VisaStepRequest;
use App\Models\Visa;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisaController extends Controller
{
    public $actionHistoryRequest;
    public $actionHistory;

    public function __construct()
    {
        $this->actionHistoryRequest = new ActionHistoryRequest();
        $this->actionHistory = new ActionHistoryController();
    }

    public function getVisa()
    {
        try {
            $visa = Visa::with('voucher.voucherCategory')->with('merchantId')->get();

            return response()->json(['visa' => $visa],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getVisaDetails($id)
    {
        try {
            $visa = Visa::with('voucher.voucherCategory')
                    ->with('merchantId')
                    ->with('visaStep')
                    ->with('visaRequirement.applicantType')
                    ->with('visaApplicationForm')
                    ->with('visaType')
                    ->find($id);

            return response()->json(['visa' => $visa],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVisa(Request $request, VisaRequirementRequest $visaRequirementRequest, VisaStepRequest $visaStepRequest, VisaApplicationFormRequest $visaApplicationFormRequest)
    {
        try {
            DB::beginTransaction();
            $voucher = Voucher::find($request->post('voucherId'));
            $visa = Visa::create([
                'visaTypeId' => $request->post('visaTypeId'),
                'voucherId' => $request->post('voucherId'),
                'merchantId' => $request->post('merchantId'),
                'country' => $request->post('country'),
                'visaFee' => $request->post('visaFee'),
                'processingFee' => $request->post('processingFee'),
            ]);
            
            $requirements = new VisaRequirementController();
            $requirements = $requirements->storeVisaRequirement($visaRequirementRequest, $visa->id);
            if($requirements != "OK") { return $requirements; }

            $steps = new VisaStepController();
            $steps = $steps->storeVisaStep($visaStepRequest, $visa->id);
            if($steps != "OK") { return $steps; }

            $applicationForm = new VisaApplicationFormController();
            $applicationForm = $applicationForm->storeVisaApplicationForm($visaApplicationFormRequest, $visa->id);
            if($applicationForm != "OK") { return $applicationForm; }

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Add Visa Voucher',
                'description' => 'Added Visa Voucher named: '. $voucher->voucherName.' with Visa ID: '.$visa->id
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if($actionHistory->message == 'Error'){ return $actionHistory; }
            
            DB::commit();
            return response()->json(['visa' => 'Visa Added!'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVisa(Request $request, VisaRequirementRequest $visaRequirementRequest, VisaStepRequest $visaStepRequest, VisaApplicationFormRequest $visaApplicationFormRequest, $id)
    {
        try {
            DB::beginTransaction();
            $visa = Visa::with('voucher')->find($id);
            $visa->visaTypeId = $request->post('visaTypeId');
            $visa->voucherId = $request->post('voucherId');
            $visa->merchantId = $request->post('merchantId');
            $visa->country = $request->post('country');
            $visa->visaFee = $request->post('visaFee');
            $visa->processingFee = $request->post('processingFee');
            $visa->save();

            $requirements = new VisaRequirementController();
            $requirements = $requirements->updateVisaRequirement($visaRequirementRequest, $id);
            if($requirements != "OK") { return $requirements; }

            $steps = new VisaStepController();
            $steps = $steps->updateVisaStep($visaStepRequest, $id);
            if($steps != "OK") { return $steps; }

            $applicationForm = new VisaApplicationFormController();
            $applicationForm = $applicationForm->updateVisaApplicationForm($visaApplicationFormRequest, $id);
            if($applicationForm != "OK") { return $applicationForm; }

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Update Visa',
                'description' => 'Update Visa Voucher named: '. $visa->voucher->voucherName.' with Visa ID: '.$visa->id
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if($actionHistory->message == 'Error'){ return $actionHistory; }
            
            DB::commit();
            return response()->json(['visa' => 'Visa Updated!'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
