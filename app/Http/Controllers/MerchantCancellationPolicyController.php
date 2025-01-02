<?php

namespace App\Http\Controllers;

use App\Http\Requests\MerchantCancellationPolicyRequest;
use App\Models\ActionHistory;
use App\Models\MerchantPolicy;
use Illuminate\Http\Request;

class MerchantCancellationPolicyController extends Controller
{
    public function getByMerchantId($merchantId) {
        try {
            $merchantCancellationPolicy = MerchantPolicy::with('merchant')->where('merchantId', $merchantId)->first();

            return response()->json(['message' => 'success', 'merchantCancellationPolicy' => $merchantCancellationPolicy], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function addOrUpdate(MerchantCancellationPolicyRequest $request) {
        try {
            $merchantCancellationPolicy = MerchantPolicy::updateOrCreate(
                [
                    'daysToCancel' => $request->input('daysToCancel'),
                    'isWithCancellationFee' => $request->input('isWithCancellationFee'),
                    'cancellationFee' => $request->input('cancellationFee'),
                    'isRefundable' => $request->input('isRefundable'),
                    'refund' => $request->input('refund'),
                    'policy' => $request->input('policy'),
                    'merchantId' => $request->input('merchantId')
                ],
            );

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add/Update Merchant Cancellation Policy",
                'description' => "Add/Update " . $merchantCancellationPolicy->merchantId . " in Merchant Cancellation Policy",
            ]);

            return response()->json(['message' => 'Merchant Cancellation Policy Created/Updated', 'id' => $merchantCancellationPolicy->id],200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
