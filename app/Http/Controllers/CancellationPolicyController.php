<?php

namespace App\Http\Controllers;

use App\Http\Requests\CancellationPolicyRequest;
use App\Models\ActionHistory;
use App\Models\CancellationPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CancellationPolicyController extends Controller
{
    public function saveCancellationPolicy(CancellationPolicyRequest $request)
    {
        try {
            DB::beginTransaction();
            $cancellationPolicy = CancellationPolicy::where('hotelId', $request->input('hotelId'))->first();
            if($cancellationPolicy != null)
            {
                $cancellationPolicy->hotelId = $request->input('hotelId');
                $cancellationPolicy->daysToCancel = $request->input('daysToCancel');
                $cancellationPolicy->isWithCancellationFee = $request->input('isWithCancellationFee');
                $cancellationPolicy->cancellationFee = $request->input('cancellationFee');
                $cancellationPolicy->isRefundable = $request->input('isRefundable');
                $cancellationPolicy->refund = $request->input('refund');
                $cancellationPolicy->policy = $request->input('policy');
                $cancellationPolicy->save();

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Update Cancellation Policy",
                    'description' => "Updated Terms and Conditions",
                ]);
                $message = "Cancellation Policy Created!";
            }
            else
            {
                CancellationPolicy::create([
                    'hotelId' => $request->input('hotelId'),
                    'daysToCancel' => $request->input('daysToCancel'),
                    'isWithCancellationFee' => $request->input('isWithCancellationFee'),
                    'cancellationFee' => $request->input('cancellationFee'),
                    'isRefundable' => $request->input('isRefundable'),
                    'refund' => $request->input('refund'),
                    'policy' => $request->input('policy'),
                ]);

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Add Cancellation Policy",
                    'description' => "Added Cancellation Policy",
                ]);
                $message = "Cancellation Policy Created!";
            }
            DB::commit();

            return response()->json(['message' => $message],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelCancellationPolicy($hotelId)
    {
        try {
            $cancellationPolicy = CancellationPolicy::where('hotelId', $hotelId)->first();

            return response()->json(['message' => 'success', 'cancellationPolicy' => $cancellationPolicy],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
