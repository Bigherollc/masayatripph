<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VoucherHighlight;
use App\Http\Requests\VoucherHighlightRequest;

class VoucherHighlightController extends Controller
{
    public function storeVoucherHighlight(VoucherHighlightRequest $request)
    {
        try {
            $voucherHighlight = new VoucherHighlight([
                'voucherId' => $request->input('voucherId'),
                'highlights' => $request->input('highlights'),
            ]);

            $voucherHighlight->save();

            return response()->json(['message' => 'Voucher Created!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVoucherHighlight(VoucherHighlightRequest $request)
    {
        try {
            $voucherHighlight = VoucherHighlight::where(
                'voucherId',
                $request->input('voucherId')
            )->first();
            $voucherHighlight->highlights = $request->input('highlights');
            $voucherHighlight->save();

            return response()->json(['message' => 'Voucher Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
