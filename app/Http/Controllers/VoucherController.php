<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherInclusionRequest;
use App\Http\Requests\VoucherPackageInclusionRequest;
use App\Http\Requests\VoucherRequest;
use App\Models\ActionHistory;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $vouchers = Voucher::with('voucherCategory')->get();

            return response()->json(['message' => 'success', 'vouchers' => $vouchers], 200);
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
    public function store(VoucherRequest $request)
    {
        try {
            DB::beginTransaction();
            $voucher = Voucher::create([
                'voucherName' => $request->input('voucherName'),
                'categoryId' => $request->input('categoryId'),
                'quantity' => $request->input('quantity'),
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'validFrom' => $request->input('validFrom'),
                'validUntil' => $request->input('validUntil'),
                'noOfPax' => $request->input('noOfPax'),
                'price' => $request->input('price'),
                'description' => $request->input('description'),
                'masayaPoints' => $request->input('masayaPoints'), 
                'status' => 1
            ]);

            // $inclusions = new VoucherInclusionController();
            // $inclusions = $inclusions->store($voucherInclusionRequest, $voucherPackageInclusionRequest);
            // if ($inclusions != "OK") { return $inclusions; }
            
            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Voucher",
                'description' => "Added " . $voucher->voucherName . " in Vouchers",
            ]);

            DB::commit();
            return response()->json(['message' => 'Voucher Created', 'id' => $voucher->id], 200);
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
            $voucher = Voucher::with('voucherCategory')->find($id);

            return response()->json(['message' => 'success', 'voucher' => $voucher], 200);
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
    public function update(VoucherRequest $request, $id)
    {
        try {
            $voucher = Voucher::find($id);
            $voucher->voucherName = $request->input('voucherName');
            $voucher->categoryId = $request->input('categoryId');
            $voucher->quantity = $request->input('quantity');
            $voucher->city = $request->input('city');
            $voucher->country = $request->input('country');
            $voucher->validFrom = $request->input('validFrom');
            $voucher->validUntil = $request->input('validUntil');
            $voucher->noOfPax = $request->input('noOfPax');
            $voucher->price = $request->input('price');
            $voucher->masayaPoints = $request->input('masayaPoints');
            $voucher->description = $request->input('description');

            $voucher->save();

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Voucher",
                'description' => "Updated " . $voucher->voucherName . " in Vouchers",
            ]);

            return response()->json(['message' => 'Voucher Updated', 'id' => $id], 200);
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
            $voucher = Voucher::find($id);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete Voucher",
                'description' => "Deleted " . $voucher->voucherName . " in Vouchers",
            ]);

            $voucher->delete();

            return response()->json(['message' => 'Voucher Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function activateDeactivateVoucher($id)
    {
        try {
            $voucher = Voucher::find($id);

            if ($voucher->status == 0) {
                $voucher->status = 1;

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Activate Voucher",
                    'description' => "Activated " . $voucher->voucherName . " in Vouchers",
                ]);
                $message = 'Voucher Activated!';
            }
            else {
                $voucher->status = 0;
                $voucher->quantity = 0;

                ActionHistory::create([
                    'userId' => auth()->id(), 
                    'action' => "Deactivate Voucher",
                    'description' => "Deactivated " . $voucher->voucherName . " in Vouchers",
                ]);
                $message = 'Voucher Deactivated!';
            }

            $voucher->save();

            return response()->json(['message' => $message, 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function getVoucherByCategory($type) {
        try {
            $category = VoucherCategory::where('category', $type)->first();
            $vouchers = Voucher::where('categoryId', $category->id)->get();

            return response()->json(['message' => 'success', 'vouchers' => $vouchers, 'categoryId' => $category->id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
