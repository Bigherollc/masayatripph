<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\VoucherCategoryRequest;
use App\Models\VoucherCategory;

class VoucherCategoryController extends Controller
{
    public function fetchHotelVoucherCategory($id)
    {
        try {
            $categories = VoucherCategory::where('hotelId', $id)->get();
            return response()->json(['message' => 'success', 'voucherCategories' => $categories],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchActiveHotelVoucherCategory($id)
    {
        try {
            $categories = VoucherCategory::where('hotelId', $id)->where('status', 1)->get();
            return response()->json(['message' => 'success', 'categories' => $categories],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeVoucherCategory(VoucherCategoryRequest $request)
    {
        try {
            $voucherCategory = new VoucherCategory([
                'category' => $request->input('category'),
                'description' => $request->input('description'),
                'status' => 1,
            ]);
            $voucherCategory->save();

            return response()->json(['message' => 'Voucher Category Created!', 'id' => $voucherCategory->id],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchVoucher($id)
    {
        try {
            $category = VoucherCategory::find($id);
            return response()->json(['message' => 'success', 'category' => $category],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVoucherCategory(VoucherCategoryRequest $request, $id)
    {
        try {
            $voucherCategory = VoucherCategory::find($id);
            $voucherCategory->category = $request->input('category');
            $voucherCategory->description = $request->input('description');
            $voucherCategory->save();

            return response()->json(['message' => 'Voucher Category Updated!', 'id' => $voucherCategory->id],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteVoucherCategory($id)
    {
        try {
            $voucherCategory = VoucherCategory::find($id);
            $voucherCategory->delete();

            return response()->json(['message' => 'Voucher Category Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateVoucherCategory($id)
    {
        try {
            $voucherCategory = VoucherCategory::find($id);
            $voucherCategory->status = 0;
            $voucherCategory->save();

            return response()->json(['message' => 'Voucher Category Deactivated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateVoucherCategory($id)
    {
        try {
            $voucherCategory = VoucherCategory::find($id);
            $voucherCategory->status = 1;
            $voucherCategory->save();

            return response()->json(['message' => 'Voucher Category Activated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllVoucherCategory()
    {
        try {
            $categories = VoucherCategory::all();
            return response()->json(['message' => 'success', 'voucherCategories' => $categories],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
