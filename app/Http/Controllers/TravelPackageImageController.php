<?php

namespace App\Http\Controllers;

use App\Http\Requests\TravelPackageImageRequest;
use App\Models\TravelPackageImage;
use Illuminate\Http\Request;

class TravelPackageImageController extends Controller
{
    public function storeTravelPackageImages(TravelPackageImageRequest $request)
    {
        try {
            for($i = 0; $i < count($request->input('imagePath')); $i++)
            {
                $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                $voucherImage = new TravelPackageImage([
                    'travelPackageId' => $request->input('travelPackageId'),
                    'imagePath' => $request->input('imagePath')[$i],
                    'status' => 0,
                    'isPrimary' => $isPrimary
                ]);
                
                $voucherImage->save();
            }

            return response()->json(['message' => 'Travel Package Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateTravelPackageImages(TravelPackageImageRequest $request)
    {
        try {
            if($request->input('newImageUpload'))
            {
                TravelPackageImage::where('travelPackageId', $request->input('travelPackageId'))->delete();
                for($i = 0; $i < count($request->input('imagePath')); $i++)
                {
                    $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                    $travelPackageImage = new TravelPackageImage([
                        'travelPackageId' => $request->input('travelPackageId'),
                        'imagePath' => $request->input('imagePath')[$i],
                        'isPrimary' => $isPrimary
                    ]);
                    
                    $travelPackageImage->save();
                }
            }
            else
            {
                $travelPackageImages = TravelPackageImage::where('travelPackageId', $request->input('travelPackageId'))->get();
                $ctr = 0;
                foreach($travelPackageImages as $image)
                {
                    $isPrimary = $request->input('primaryImageIndex') == $ctr ? 1 : 0;
                    $image->isPrimary = $isPrimary;
                    $image->save();

                    $ctr++;
                }
            }

            return response()->json(['message' => 'Travel Package Image Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
