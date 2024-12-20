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
            $cancellationPolicy = CancellationPolicy::where('hotelId', $request->post('hotelId'))->first();
            if($cancellationPolicy != null)
            {
                $cancellationPolicy->hotelId = $request->post('hotelId');
                $cancellationPolicy->daysToCancel = $request->post('daysToCancel');
                $cancellationPolicy->isWithCancellationFee = $request->post('isWithCancellationFee');
                $cancellationPolicy->cancellationFee = $request->post('cancellationFee');
                $cancellationPolicy->isRefundable = $request->post('isRefundable');
                $cancellationPolicy->refund = $request->post('refund');
                $cancellationPolicy->policy = $request->post('policy');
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
                    'hotelId' => $request->post('hotelId'),
                    'daysToCancel' => $request->post('daysToCancel'),
                    'isWithCancellationFee' => $request->post('isWithCancellationFee'),
                    'cancellationFee' => $request->post('cancellationFee'),
                    'isRefundable' => $request->post('isRefundable'),
                    'refund' => $request->post('refund'),
                    'policy' => $request->post('policy'),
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
