<?php

namespace App\Services;

use App\Models\ActionHistory;
use App\Models\TravelPackage;
use App\Models\VoucherImage;
use App\Models\VoucherPackageExclusion;
use App\Models\VoucherPackageInclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\StorageSetting\Models\StorageSetting;

class TourPackageService
{
    public function update(Request $request, $category, $subCategory, $touristType, $id)
    {
        $travelPackage = TravelPackage::find($id);
        $this->validateImages($request);
        $this->updatePackage($travelPackage, $request);
        $this->updateVoucher($travelPackage, $request);
        $this->updateVoucherImages($request);
        $this->removeVoucherImage($travelPackage, $request);
        $this->checkVoucherInclusion($travelPackage, $request);
        $this->checkVoucherExclusion($travelPackage, $request);

        ActionHistory::create([
            'userId' => auth()->id(),
            'action' => 'Add Travel Package',
            'description' => 'Added '.$request->input('packageName').' in Travel Package',
        ]);

        return ['message' => 'Travel Package Created!', 'id' => $travelPackage->id];
    }


    public function updatePackage(TravelPackage $travelPackage, Request $request)
    {
        $travelPackage->update($request->only([
            'merchantId',
            'accommodation',
            'transportation',
            'itinerary',
            'latitude',
            'longitude',
        ]));
    }


    public function validateImages(Request $request)
    {
        $imagePath = [];
        if ($request->hasFile('image')) {
            // Custom validation for file to upload
            $validator = Validator::make($request->all(), [
                'image.*' => 'mimes:jpeg,jpg,png|max:2048',
            ]);
            if ($validator->fails()) {
                $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $images = $request->file('image');
            $ctr = 0;
            foreach ($images as $image) {
                $imagePath[$ctr] = Storage::disk(StorageSetting::getDefaultDisk())->put('voucher_images', $image);
                $ctr++;
            }
        }
    }

    public function updateVoucher(TravelPackage $travelPackage, Request $request)
    {
        return $travelPackage->voucher()->update($request->only([
            'voucherName',
            'categoryId',
            'quantity',
            'city',
            'country',
            'validFrom',
            'validUntil',
            'noOfPax',
            'price',
            'masayaPoints',
            'description',
        ]));
    }

    public function updateVoucherImages($request)
    {
        try {
            if($request->has('imagePath')) {
                for ($i = 0; $i < count($request->input('imagePath')); $i++) {
                    $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                    $voucherImage = new VoucherImage([
                        'voucherId' => $request->input('voucherId'),
                        'imagePath' => $request->input('imagePath')[$i],
                        'isPrimary' => $isPrimary,
                    ]);

                    $voucherImage->save();
                }
            }


        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    public function removeVoucherImage(TravelPackage $travelPackage, Request $request){
        // Voucher Image
        $images = VoucherImage::where('voucherId', $travelPackage->voucherId)->get();
        $ctr = 0;
        foreach ($images as $image) {
            if ($request->input('toDelete')[$ctr] == 1) {
                $this->deleteImage($image->id);
            } else {

                $image->isPrimary = $request->input('primaryImageIndex') == $ctr;
                $image->save();
            }
            $ctr++;
        }

    }
    public function deleteImage($id)
    {
        try {
            $voucherImage = VoucherImage::find($id);
            Storage::delete($voucherImage->imagePath);
            $voucherImage->delete();

        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    public function checkVoucherInclusion(TravelPackage $travelPackage, Request $request){
        // Voucher Inclusion
        VoucherPackageInclusion::where('voucherId', $travelPackage->voucherId)->delete();
        if (! empty($request->input('inclusions'))) {
            for ($x = 0; $x < count($request->input('inclusions')); $x++) {
                $voucherPackageInclusionRequest = [
                    'isHighlight' => 0,
                    'voucherId' => $travelPackage->voucherId,
                ];
                $this->storeVoucherInclusion($voucherPackageInclusionRequest, $request->input('inclusions')[$x]);

            }
        }

    }
    public function checkVoucherExclusion(TravelPackage $travelPackage,Request $request){

        // Voucher Exclusion
        VoucherPackageExclusion::where('voucherId', $travelPackage->voucherId)->delete();
        if (! empty($request->input('exclusions'))) {
            for ($x = 0; $x < count($request->input('exclusions')); $x++) {
                $voucherPackageInclusionRequest = [
                    'isHighlight' => 0,
                    'voucherId' => $travelPackage->voucherId,
                ];
                 $this->storeVoucherExclusion($voucherPackageInclusionRequest, $request->input('exclusions')[$x]);

            }
        }
    }

    public function storeVoucherInclusion($request,$voucherInclusionId)
    {
        try {
            $voucherPackageInclusion = new VoucherPackageInclusion([
                'voucherInclusionId' => $voucherInclusionId,
                'voucherId' => $request['voucherId'],
                'isHighlight' => $request['isHighlight'],
            ]);

            $voucherPackageInclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Voucher Package Inclusion',
                'description' => 'Added '.$voucherPackageInclusion->voucherId.' in Voucher Package Inclusions',
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    public function storeVoucherExclusion($request,$voucherExclusionId)
    {
        try {
            $voucherPackageExclusion = new VoucherPackageExclusion([
                'voucherExclusionId' => $voucherExclusionId,
                'voucherId' => $request['voucherId'],
                'isHighlight' => $request['isHighlight'],
            ]);

            $voucherPackageExclusion->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Voucher Package Exclusion',
                'description' => 'Added '.$voucherPackageExclusion->voucherId.' in Voucher Package Exclusions',
            ]);


        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }
}
