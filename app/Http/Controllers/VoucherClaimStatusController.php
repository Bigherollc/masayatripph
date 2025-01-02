<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\VoucherClaimStatusRequest;
use App\Models\ActionHistory;
use App\Models\VoucherClaimStatus;

class VoucherClaimStatusController extends Controller
{

    public function fetchAllClaimStatus()
    {
        try {
            $voucherClaimStatus = VoucherClaimStatus::all();

            return response()->json(['message' => 'Voucher Claim Status Created!', 'voucherClaimStatus' => $voucherClaimStatus],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVoucherStatus(VoucherClaimStatusRequest $request)
    {
        try {
            $voucherClaimStatus = new VoucherClaimStatus([
                'claimStatus' => $request->input('claimStatus'),
            ]);
            $voucherClaimStatus->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Voucher Claim Status",
                'description' => "Added " . $request->input('claimStatus') . "  in Voucher Claim Status",
            ]);

            return response()->json(['message' => 'Voucher Claim Status Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVoucherStatus(VoucherClaimStatusRequest $request)
    {
        try {
            $voucherClaimStatus = VoucherClaimStatus::find($request->input('id'));
            $voucherClaimStatus->claimStatus = $request->input('claimStatus');
            $voucherClaimStatus->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Voucher Claim Status",
                'description' => "Updated " . $request->input('claimStatus') . "  in Voucher Claim Status",
            ]);

            return response()->json(['message' => 'Voucher Claim Status Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
