<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantTermsAndConditionRequest;
use App\Models\ActionHistory;
use App\Models\MerchantTermsAndCondition;
use Illuminate\Http\Request;

class MerchantTermsAndConditionsController extends Controller
{
    public function getByMerchantId($merchantId) {
        try {
            $merchantTermsAndConditions = MerchantTermsAndCondition::with('merchant')->where('merchantId', $merchantId)->first();

            return response()->json(['message' => 'success', 'merchantTermsAndConditions' => $merchantTermsAndConditions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function addOrUpdate(MerchantTermsAndConditionRequest $request) {
        try {
            if ($request->input('termsAndConditions') == null) {
                return response()->json(['success' => false, 'message' => 'Error', 'errors' => [["Terms and Conditions is Required!"]]]);
            }
            $merchantTermAndCondition = MerchantTermsAndCondition::updateOrCreate(
                ['merchantId' => $request->input('merchantId')],
                ['termsAndConditions' => $request->input('termsAndConditions')],
            );

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add/Update Merchant Terms and Conditions",
                'description' => "Add/Update " . $merchantTermAndCondition->merchantId . " in Merchant Terms and Conditions",
            ]);

            return response()->json(['message' => 'Merchant Terms and Conditions Created/Updated', 'id' => $merchantTermAndCondition->id],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
