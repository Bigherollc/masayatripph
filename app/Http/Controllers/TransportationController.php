<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionHistoryRequest;
use App\Http\Requests\CarRentalRequest;
use App\Http\Requests\TransportationRequest;
use App\Http\Requests\VoucherImageRequest;
use App\Http\Requests\VoucherPackageInclusionRequest;
use App\Http\Requests\VoucherRequest;
use App\Models\Transportation;
use App\Models\TransportationCategory;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\VoucherImage;
use App\Models\VoucherPackageExclusion;
use App\Models\VoucherPackageInclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransportationController extends Controller
{
    public $actionHistoryRequest;
    public $actionHistory;
    public $voucherController;
    public $voucherRequest;
    public $voucherImageRequest;
    public $voucherImageController;
    public $carRentalRequest;
    public $carRentalController;
    public $voucherPackageInclusionController;    
    public $voucherPackageExclusionController;
    public $voucherPackageInclusionRequest;

    public function __construct()
    {
        $this->actionHistoryRequest = new ActionHistoryRequest();
        $this->actionHistory = new ActionHistoryController();
        $this->voucherController = new VoucherController();
        $this->voucherRequest = new VoucherRequest();
        $this->voucherImageRequest = new VoucherImageRequest();
        $this->voucherImageController = new VoucherImageController();
        $this->carRentalRequest = new CarRentalRequest();
        $this->carRentalController = new CarRentalController();
        $this->voucherPackageInclusionRequest = new VoucherPackageInclusionRequest();
        $this->voucherPackageInclusionController = new VoucherPackageInclusionController();
        $this->voucherPackageExclusionController = new VoucherPackageExclusionController();
    }

    public function getTransportations()
    {
        try {
            $transportations = Transportation::whereHas('voucher', function($voucher){
                                $voucher->whereDate('validUntil', '>=', date('Y-m-d'));
                            })->with('transportationCategory')->with('voucher')->with('merchant')->get();
            return response()->json(['message' => 'success', 'transportations' => $transportations],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getObsoleteTransportations()
    {
        try {
            $transportations = Transportation::whereHas('voucher', function($voucher){
                                    $voucher->whereDate('validUntil', '<', date('Y-m-d'));
                                })->with('transportationCategory')->with('voucher')->with('merchant')->get();

            return response()->json(['message' => 'success', 'transportations' => $transportations],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTransportationDetails($id)
    {
        try {
            $transportation = Transportation::with('transportationCategory')->with('voucher.voucherImage')
                            ->with('merchant')->with('carRental')
                            ->with('voucher.packageInclusion')->with('voucher.packageExclusion')
                            ->find($id);
            return response()->json(['message' => 'success', 'transportation' => $transportation],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeTransportation(TransportationRequest $request)
    {
        try {
            DB::beginTransaction();
            // Voucher
            $this->voucherRequest->request->add([
                'voucherName' => $request->input('voucherName'),
                'categoryId' => VoucherCategory::transportation(),
                'quantity' => $request->input('quantity'),
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'validFrom' => $request->input('validFrom'),
                'validUntil' => $request->input('validUntil'),
                'noOfPax' => $request->input('noOfPax'),
                'price' => $request->input('price'),
                'masayaPoints' => $request->input('masayaPoints'),
                'description' => $request->input('description'),
            ]);
            $voucher = $this->voucherController->store($this->voucherRequest);
            $voucher = json_decode($voucher->getContent());
            if($voucher->message == 'Error'){ return $voucher; }

            // Transportation
            $voucher = Voucher::find($voucher->id);
            $transportation = Transportation::create([
                'transportationCategoryId' => $request->input('transportationCategoryId'),
                'voucherId' => $voucher->id,
                'merchantId' => $request->input('merchantId'),
                'startingPoint' => $request->input('startingPoint'),
                'endPoint' => $request->input('endPoint'),
            ]);

            // Voucher Image
            $this->voucherImageRequest->request->add([
                'imagePath' => $request->input('imagePath'),
                'voucherId' => $voucher->id,
                'primaryImageIndex' => $request->input('primaryImageIndex')
            ]);
            $voucherImage = $this->voucherImageController->storeVoucherImage($this->voucherImageRequest);
            $voucherImage = json_decode($voucherImage->getContent());
            if($voucherImage->message == 'Error'){ return $voucherImage; }

            // Car Rental
            if($request->input('transportationCategoryId') == TransportationCategory::carRental())
            {
                $this->carRentalRequest->request->add([
                    'transportationId' => $transportation->id,
                    'carModel' => $request->input('carModel'),
                    'plateNo' => $request->input('plateNo'),
                    'carType' => $request->input('carType'),
                    'capacity' => $request->input('capacity'),
                ]);

                $carRental = $this->carRentalController->storeCarRental($this->carRentalRequest);
                $carRental = json_decode($carRental->getContent());
                if($carRental->message == 'Error'){ return $carRental; }
            }

            
            // Voucher Inclusion
            if(!empty($request->input('inclusions')))
            {
                for($x=0; $x<count($request->input('inclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageInclusion = $this->voucherPackageInclusionController->store($this->voucherPackageInclusionRequest, $request->input('inclusions')[$x]);
                    $voucherPackageInclusion = json_decode($voucherPackageInclusion->getContent());
                    if($voucherPackageInclusion->message == 'Error'){ return $voucherPackageInclusion; }
                }
            }

            // Voucher Exclusion
            if(!empty($request->input('exclusions')))
            {
                for($x=0; $x<count($request->input('exclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageExclusion = $this->voucherPackageExclusionController->store($this->voucherPackageInclusionRequest, $request->input('exclusions')[$x]);
                    $voucherPackageExclusion = json_decode($voucherPackageExclusion->getContent());
                    if($voucherPackageExclusion->message == 'Error'){ return $voucherPackageExclusion; }
                }
            }

            // Action History
            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Add Transportation Voucher',
                'description' => 'Added transportation voucher with name: '.$voucher->voucherName.' Transporation ID: '.$transportation->id
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if($actionHistory->message == 'Error'){ return $actionHistory; }

            DB::commit();
            return response()->json(['message' => 'Transportation Voucher Added!'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateTransportation(TransportationRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            // Transportation
            $transportation = Transportation::with('voucher')->with('carRental')->find($id);

            // Voucher
            $this->voucherRequest->request->add([
                'voucherName' => $request->input('voucherName'),
                'categoryId' => VoucherCategory::transportation(),
                'quantity' => $request->input('quantity'),
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'validFrom' => $request->input('validFrom'),
                'validUntil' => $request->input('validUntil'),
                'noOfPax' => $request->input('noOfPax'),
                'price' => $request->input('price'),
                'masayaPoints' => $request->input('masayaPoints'),
                'description' => $request->input('description'),
            ]);
            $voucher = $this->voucherController->update($this->voucherRequest, $transportation->voucherId);
            $voucher = json_decode($voucher->getContent());
            if($voucher->message == 'Error'){ return $voucher; }

            // Voucher Image
            $this->voucherImageRequest->request->add([
                'imagePath' => $request->input('imagePath'),
                'voucherId' => $voucher->id,
                'primaryImageIndex' => -1 // just add images
            ]);
            $voucherImage = $this->voucherImageController->storeVoucherImage($this->voucherImageRequest);
            $voucherImage = json_decode($voucherImage->getContent());
            if($voucherImage->message == 'Error'){ return $voucherImage; }

            $imageToDelete = VoucherImage::where('voucherId', $transportation->voucherId)->get();
            $ctr = 0;
            foreach($imageToDelete as $image)
            {
                if($request->input('toDelete')[$ctr] == 1)
                {
                    Storage::delete($image['imagePath']);
                    $image->delete();
                } 
                else
                {
                    // set the primary image
                    $image->isPrimary = $request->input('primaryImageIndex') == $ctr; // if primaryImageIndex is equal to $ctr
                    $image->save();
                }

                $ctr++;
            }

            // Car Rental
            if($request->input('transportationCategoryId') == TransportationCategory::carRental())
            {
                $this->carRentalRequest->request->add([
                    'transportationId' => $transportation->id,
                    'carModel' => $request->input('carModel'),
                    'plateNo' => $request->input('plateNo'),
                    'carType' => $request->input('carType'),
                    'capacity' => $request->input('capacity'),
                ]);

                if($transportation->transportationCategoryId == TransportationCategory::carRental())
                {
                    $carRental = $this->carRentalController->updateCarRental($this->carRentalRequest, $transportation->carRental->id);
                }
                else
                {
                    $carRental = $this->carRentalController->storeCarRental($this->carRentalRequest);
                }

                $carRental = json_decode($carRental->getContent());
                if($carRental->message == 'Error'){ return $carRental; }
            }
            else
            {
                if($transportation->transportationCategoryId == TransportationCategory::carRental())
                {
                    $carRental = $this->carRentalController->deleteCarRental($transportation->carRental->id);
                    
                    $carRental = json_decode($carRental->getContent());
                    if($carRental->message == 'Error'){ return $carRental; }
                }

                
            }
           
            
            $transportation->transportationCategoryId = $request->input('transportationCategoryId');
            $transportation->merchantId = $request->input('merchantId');
            $transportation->startingPoint = $request->input('startingPoint');
            $transportation->endPoint = $request->input('endPoint');
            $transportation->save();

            // Voucher Inclusion
            VoucherPackageInclusion::where('voucherId', $transportation->voucherId)->delete();
            if(!empty($request->input('inclusions')))
            {
                for($x=0; $x<count($request->input('inclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageInclusion = $this->voucherPackageInclusionController->store($this->voucherPackageInclusionRequest, $request->input('inclusions')[$x]);
                    $voucherPackageInclusion = json_decode($voucherPackageInclusion->getContent());
                    if($voucherPackageInclusion->message == 'Error'){ return $voucherPackageInclusion; }
                }
            }

            // Voucher Exclusion
            VoucherPackageExclusion::where('voucherId', $transportation->voucherId)->delete();
            if(!empty($request->input('exclusions')))
            {
                for($x=0; $x<count($request->input('exclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageExclusion = $this->voucherPackageExclusionController->store($this->voucherPackageInclusionRequest, $request->input('exclusions')[$x]);
                    $voucherPackageExclusion = json_decode($voucherPackageExclusion->getContent());
                    if($voucherPackageExclusion->message == 'Error'){ return $voucherPackageExclusion; }
                }
            }

            $this->actionHistoryRequest->request->add([
                'userId' => Auth::id(),
                'action' => 'Update Transportation Voucher',
                'description' => 'Updated transportation voucher with name: '.$transportation->voucher->voucherName.' Transporation ID: '.$id
            ]);
            $actionHistory = $this->actionHistory->storeActionHistories($this->actionHistoryRequest);
            $actionHistory = json_decode($actionHistory->getContent());
            if($actionHistory->message == 'Error'){ return $actionHistory; }

            DB::commit();
            return response()->json(['message' => 'Transportation Updated!'],200);
        }
        catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
