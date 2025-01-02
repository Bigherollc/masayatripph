<?php

namespace App\Http\Controllers;

use App\Models\ActionHistory;
use App\Models\VoucherCategory;
use App\Models\VoucherExclusion;
use Illuminate\Http\Request;

class VoucherExclusionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $voucherExclusions = VoucherExclusion::with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'voucherExclusions' => $voucherExclusions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function tours()
    {
        try {
            $tours = VoucherCategory::tours();
            $voucherExclusions = VoucherExclusion::where('voucherCategoryId', $tours)->with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'voucherExclusions' => $voucherExclusions, 'voucherCategoryId' => $tours], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function transportation()
    {
        try {
            $transportation = VoucherCategory::transportation();
            $voucherExclusions = VoucherExclusion::where('voucherCategoryId', $transportation)->with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'voucherExclusions' => $voucherExclusions, 'voucherCategoryId' => $transportation], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function dinings()
    {
        try {
            $dinings = VoucherCategory::dining();
            $voucherInclusions = VoucherExclusion::where('voucherCategoryId', $dinings)->with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'voucherExclusions' => $voucherInclusions,  'voucherCategoryId' => $dinings], 200);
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
    public function store(Request $request)
    {
        try {
            $voucherExclusion = new VoucherExclusion([
                'voucherCategoryId' => $request->input('voucherCategoryId'),
                'icon' => $request->input('icon'),
                'exclusion' => $request->input('exclusion'),
            ]);

            $voucherExclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Voucher Exclusion",
                'description' => "Added " . $voucherExclusion->exclusion . " in Voucher Exclusions",
            ]);
            
            return response()->json(['message' => 'Voucher Exclusion Created', 'id' => $voucherExclusion->id, 'exclusion' => $voucherExclusion], 200);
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
    public function show($id)
    {
        try {
            $voucherExclusion = VoucherExclusion::with('voucherCategory')->find($id);

            return response()->json(['message' => 'success', 'voucherExclusion' => $voucherExclusion], 200);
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
    public function update(Request $request, $id)
    {
        try {
            $voucherExclusion = VoucherExclusion::find($id);
            $voucherExclusion->voucherCategoryId = $request->input('voucherCategoryId');
            $voucherExclusion->icon = $request->input('icon');
            $voucherExclusion->exclusion = $request->input('exclusion');

            $voucherExclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Voucher Exclusion",
                'description' => "Updated " . $voucherExclusion->exclusion . " in Voucher Exclusions",
            ]);

            return response()->json(['message' => 'Voucher Exclusion Updated', 'id' => $id], 200);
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
    public function destroy($id)
    {
        try {

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
