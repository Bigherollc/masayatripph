<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\VoucherImageRequest;
use App\Models\VoucherImage;
use Illuminate\Support\Facades\Storage;

class VoucherImageController extends Controller
{
    public function storeVoucherImage(VoucherImageRequest $request)
    {
        try {
            for($i = 0; $i < count($request->input('imagePath')); $i++)
            {
                $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                $voucherImage = new VoucherImage([
                    'voucherId' => $request->input('voucherId'),
                    'imagePath' => $request->input('imagePath')[$i],  
                    'isPrimary' => $isPrimary,
                ]);
                
                $voucherImage->save();
            }

            return response()->json(['message' => 'Voucher Image Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateVoucherImage(VoucherImageRequest $request)
    {
        try {
            if($request->input('newImageUpload'))
            {
                $voucherImage = VoucherImage::where('voucherId', $request->input('voucherId'))->delete();
                for($i = 0; $i < count($request->input('imagePath')); $i++)
                {
                    $voucherImage = new VoucherImage([
                        'voucherId' => $request->input('voucherId'),
                        'imagePath' => $request->input('imagePath')[$i],
                    ]);
                    
                    $voucherImage->save();
                }
            }

            return response()->json(['message' => 'Voucher Image Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteImage($id)
    {
        try {
            $voucherImage = VoucherImage::find($id);
            Storage::delete($voucherImage->imagePath);
            $voucherImage->delete();
            
        
            return response()->json(['message' => 'Voucher Image Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
