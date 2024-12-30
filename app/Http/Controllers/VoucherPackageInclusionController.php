<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherInclusionRequest;
use App\Http\Requests\VoucherPackageInclusionRequest;
use App\Models\ActionHistory;
use App\Models\VoucherPackageInclusion;
use Illuminate\Http\Request;

class VoucherPackageInclusionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $voucherPackageInclusions = VoucherPackageInclusion::with('voucherInclusion')->with('voucher')->get();

            return response()->json(['message' => 'success', 'voucherPackageInclusions' => $voucherPackageInclusions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VoucherPackageInclusionRequest $request, $voucherInclusionId)
    {
        try {
            $voucherPackageInclusion = new VoucherPackageInclusion([
                'voucherInclusionId' => $voucherInclusionId,
                'voucherId' => $request->input('voucherId'),
                'isHighlight' => $request->input('isHighlight'),
            ]);

            $voucherPackageInclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Voucher Package Inclusion",
                'description' => "Added " . $voucherPackageInclusion->voucherId . " in Voucher Package Inclusions",
            ]);

            // return "OK";
            return response()->json(['message' => 'Voucher Package Inclusion Created', 'id' => $voucherPackageInclusion->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($voucherId)
    {
        try {
            $voucherPackageInclusion = VoucherPackageInclusion::with('voucher')->with('voucherInclusion')->where('voucherId', $voucherId)->first();

            return response()->json(['message' => 'success', 'voucherPackageInclusion' => $voucherPackageInclusion], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(VoucherPackageInclusionRequest $request, $id)
    {
        try {
            $voucherPackageInclusion = VoucherPackageInclusion::find($id);
            $voucherPackageInclusion->voucherInclusionId = $request->input('voucherInclusionId');
            $voucherPackageInclusion->voucherId = $request->input('voucherId');
            $voucherPackageInclusion->isHighLight = $request->input('isHighlight');

            $voucherPackageInclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Voucher Package Inclusion",
                'description' => "Updated " . $voucherPackageInclusion->voucherId . " in Voucher Package Inclusions",
            ]);

            return response()->json(['message' => 'Voucher Package Inclusion Created', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        try {
            $voucherPackageInclusion = VoucherPackageInclusion::find($id);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete Voucher Package Inclusion",
                'description' => "Deleted " . $voucherPackageInclusion->voucherId . " in Voucher Package Inclusions",
            ]);

            $voucherPackageInclusion->delete();

            return response()->json(['message' => 'Voucher Package Inclusion Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
