<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherPackageInclusionRequest;
use App\Models\ActionHistory;
use App\Models\VoucherPackageExclusion;
use Illuminate\Http\Request;

class VoucherPackageExclusionController extends Controller
{
    public function store(VoucherPackageInclusionRequest $request, $voucherExclusionId)
    {
        try {
            $voucherPackageExclusion = new VoucherPackageExclusion([
                'voucherExclusionId' => $voucherExclusionId,
                'voucherId' => $request->input('voucherId'),
                'isHighlight' => $request->input('isHighlight'),
            ]);

            $voucherPackageExclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Voucher Package Exclusion",
                'description' => "Added " . $voucherPackageExclusion->voucherId . " in Voucher Package Exclusions",
            ]);

            // return "OK";
            return response()->json(['message' => 'Voucher Package Exclusion Created', 'id' => $voucherPackageExclusion->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
