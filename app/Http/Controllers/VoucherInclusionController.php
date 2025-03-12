<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherInclusionRequest;
use App\Http\Requests\VoucherPackageInclusionRequest;
use App\Models\ActionHistory;
use App\Models\VoucherCategory;
use App\Models\VoucherInclusion;
use Illuminate\Http\Request;

class VoucherInclusionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $voucherInclusions = VoucherInclusion::with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'voucherInclusions' => $voucherInclusions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function tours(Request $request)
    {
        try {
            $tours = VoucherCategory::tours();
            $voucherInclusions = VoucherInclusion::where('voucherCategoryId', $tours)->with('voucherCategory')->get();

            $data = ['message' => 'success', 'voucherInclusions' => $voucherInclusions,  'voucherCategoryId' => $tours];

            if ($request->wantsJson()) {
                return response()->json($data, 200);
            } else {
                return $data;
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function transportation()
    {
        try {
            $transportation = VoucherCategory::transportation();
            $voucherInclusions = VoucherInclusion::where('voucherCategoryId', $transportation)->with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'voucherInclusions' => $voucherInclusions,  'voucherCategoryId' => $transportation], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function dinings()
    {
        try {
            $dinings = VoucherCategory::dining();
            $voucherInclusions = VoucherInclusion::where('voucherCategoryId', $dinings)->with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'voucherInclusions' => $voucherInclusions,  'voucherCategoryId' => $dinings], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage-setting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VoucherInclusionRequest $request, VoucherPackageInclusionRequest $voucherPackageInclusionRequest)
    {
        try {
            $voucherInclusion = new VoucherInclusion([
                'voucherCategoryId' => $request->input('voucherCategoryId'),
                'icon' => $request->input('icon'),
                'inclusion' => $request->input('inclusion'),
            ]);

            $voucherInclusion->save();

            $packageInclusions = new VoucherPackageInclusionController;
            $packageInclusions = $packageInclusions->store($voucherPackageInclusionRequest, $voucherInclusion->id);
            if ($packageInclusions != 'OK') {
                return $packageInclusions;
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Voucher Inclusion',
                'description' => 'Added '.$voucherInclusion->inclusion.' in Voucher Inclusion',
            ]);

            return 'OK';
            // return "response()->json(['message' => 'Voucher Inclusion Created', 'id' => $voucherInclusion->id], 200");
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
            $voucherInclusion = VoucherInclusion::with('voucherCategory')->find($id);

            return response()->json(['message' => 'success', 'voucherInclusion' => $voucherInclusion], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage-setting.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(VoucherInclusionRequest $request, $id)
    {
        try {
            $voucherInclusion = VoucherInclusion::find($id);
            $voucherInclusion->voucherCategoryId = $request->input('voucherCategoryId');
            $voucherInclusion->icon = $request->input('icon');
            $voucherInclusion->inclusion = $request->input('inclusion');

            $voucherInclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Voucher Inclusion',
                'description' => 'Updated '.$voucherInclusion->inclusion.' in Voucher Inclusion',
            ]);

            return response()->json(['message' => 'Vocher Inclusion Updated', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage-setting.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        try {
            $voucherInclusion = VoucherInclusion::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Voucher Inclusion',
                'description' => 'Deleted '.$voucherInclusion->inclusion.' in Voucher Inclusion',
            ]);

            $voucherInclusion->delete();

            return response()->json(['message' => 'Voucher Inclusion Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeInclusion(VoucherInclusionRequest $request)
    {
        try {
            $voucherInclusion = new VoucherInclusion([
                'voucherCategoryId' => $request->input('voucherCategoryId'),
                'icon' => $request->input('icon'),
                'inclusion' => $request->input('inclusion'),
            ]);

            $voucherInclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Voucher Inclusion',
                'description' => 'Added '.$voucherInclusion->inclusion.' in Voucher Inclusion',
            ]);

            return response()->json(['message' => 'Voucher Inclusion Created', 'id' => $voucherInclusion->id, 'inclusion' => $voucherInclusion], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
