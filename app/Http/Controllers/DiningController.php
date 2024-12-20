<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiningRequest;
use App\Http\Requests\VoucherImageRequest;
use App\Http\Requests\VoucherPackageInclusionRequest;
use App\Http\Requests\VoucherRequest;
use App\Models\ActionHistory;
use App\Models\Dining;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\VoucherImage;
use App\Models\VoucherPackageExclusion;
use App\Models\VoucherPackageInclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DiningController extends Controller
{
    private $voucherRequest;
    private $voucherController;
    private $voucherImageRequest;
    private $voucherImageController;
    public $voucherPackageInclusionController;
    public $voucherPackageInclusionRequest;
    public $voucherPackageExclusionController;

    public function __construct()
    {
        $this->voucherRequest = new VoucherRequest();
        $this->voucherController = new VoucherController();
        $this->voucherImageRequest = new VoucherImageRequest();
        $this->voucherImageController = new VoucherImageController();
        $this->voucherPackageInclusionRequest = new VoucherPackageInclusionRequest();
        $this->voucherPackageInclusionController = new VoucherPackageInclusionController();
        $this->voucherPackageExclusionController = new VoucherPackageExclusionController();
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $diningsActive = Dining::with('voucher')->with('merchant')->whereHas('voucher', function($query) {
                $query->whereDate('validUntil', '>=', date('Y-m-d'));
            })->get();

            $diningsUnactive = Dining::with('voucher')->with('merchant')->whereHas('voucher', function($query) {
                $query->whereDate('validUntil', '<', date('Y-m-d'));
            })->get();

            return response()->json(['message' => 'success', 'diningsActive' => $diningsActive, 'diningsUnactive' => $diningsUnactive], 200);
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
    public function store(DiningRequest $request)
    {
        try {
            DB::beginTransaction();
            // Voucher
            $this->voucherRequest->request->add([
                'voucherName' => $request->post('voucherName'),
                'categoryId' => VoucherCategory::dining(),
                'quantity' => $request->post('quantity'),
                'city' => $request->post('city'),
                'country' => $request->post('country'),
                'validFrom' => $request->post('validFrom'),
                'validUntil' => $request->post('validUntil'),
                'noOfPax' => $request->post('noOfPax'),
                'price' => $request->post('price'),
                'masayaPoints' => $request->post('masayaPoints'),
                'description' => $request->post('description'),
            ]);
            $voucher = $this->voucherController->store($this->voucherRequest);
            $voucher = json_decode($voucher->getContent());
            if($voucher->message == 'Error'){ return $voucher; }

            $dining = new Dining([
                'voucherId' => $voucher->id,
                'merchantId' => $request->post('merchantId'),
                'latitude' => $request->post('latitude'),
                'longitude' => $request->post('longitude'),
            ]);

            $dining->save();

            // Voucher Image
            $this->voucherImageRequest->request->add([
                'imagePath' => $request->post('imagePath'),
                'voucherId' => $voucher->id,
                'primaryImageIndex' => $request->post('primaryImageIndex'),
            ]);
            $voucherImage = $this->voucherImageController->storeVoucherImage($this->voucherImageRequest);
            $voucherImage = json_decode($voucherImage->getContent());
            if($voucherImage->message == 'Error'){ return $voucherImage; }

            // Voucher Inclusion
            if(!empty($request->post('inclusions')))
            {
                for($x=0; $x<count($request->post('inclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageInclusion = $this->voucherPackageInclusionController->store($this->voucherPackageInclusionRequest, $request->post('inclusions')[$x]);
                    $voucherPackageInclusion = json_decode($voucherPackageInclusion->getContent());
                    if($voucherPackageInclusion->message == 'Error'){ return $voucherPackageInclusion; }
                }
            }

            // Voucher Exclusion
            if(!empty($request->post('exclusions')))
            {
                for($x=0; $x<count($request->post('exclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageExclusion = $this->voucherPackageExclusionController->store($this->voucherPackageInclusionRequest, $request->post('exclusions')[$x]);
                    $voucherPackageExclusion = json_decode($voucherPackageExclusion->getContent());
                    if($voucherPackageExclusion->message == 'Error'){ return $voucherPackageExclusion; }
                }
            }

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Add Dining",
                'description' => "Added " . $dining->id . " in Dinings",
            ]);

            DB::commit();
            return response()->json(['message' => 'Dining Created', 'id' => $dining->id], 200);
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
            $dining = Dining::with('voucher.voucherImage')->with('voucher.packageInclusion.voucherInclusion')->with('voucher.packageExclusion.voucherExclusion')->with('merchant')->find($id);

            return response()->json(['message' => 'success', 'dining' => $dining], 200);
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
    public function update(DiningRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $dining = Dining::find($id);
            $dining->merchantId = $request->post('merchantId');
            $dining->latitude = $request->post('latitude');
            $dining->longitude = $request->post('longitude');
            $dining->save();

            $voucher = Voucher::find($dining->voucherId);
            $voucher->voucherName = $request->post('voucherName');
            $voucher->quantity = $request->post('quantity');
            $voucher->city = $request->post('city');
            $voucher->country = $request->post('country');
            $voucher->validFrom = $request->post('validFrom');
            $voucher->validUntil = $request->post('validUntil');
            $voucher->noOfPax = $request->post('noOfPax');
            $voucher->quantity = $request->post('quantity');
            $voucher->price = $request->post('price');
            $voucher->masayaPoints = $request->post('masayaPoints');
            $voucher->description = $request->post('description');

            $voucher->save();

            // Voucher Image
            $this->voucherImageRequest->request->add([
                'imagePath' => $request->post('imagePath'),
                'voucherId' => $voucher->id,
                'primaryImageIndex' => -1 // just add images
            ]);
            $voucherImage = $this->voucherImageController->storeVoucherImage($this->voucherImageRequest);
            $voucherImage = json_decode($voucherImage->getContent());
            if($voucherImage->message == 'Error'){ return $voucherImage; }

            $imageToDelete = VoucherImage::where('voucherId', $dining->voucherId)->get();
            $ctr = 0;
            foreach($imageToDelete as $image)
            {
                if($request->post('toDelete')[$ctr] == 1)
                {
                    Storage::delete($image['imagePath']);
                    $image->delete();
                } 
                else
                {
                    // set the primary image
                    $image->isPrimary = $request->post('primaryImageIndex') == $ctr; // if primaryImageIndex is equal to $ctr
                    $image->save();
                }

                $ctr++;
            }

            // Voucher Inclusion
            VoucherPackageInclusion::where('voucherId', $dining->voucherId)->delete();
            if(!empty($request->post('inclusions')))
            {
                for($x=0; $x<count($request->post('inclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageInclusion = $this->voucherPackageInclusionController->store($this->voucherPackageInclusionRequest, $request->post('inclusions')[$x]);
                    $voucherPackageInclusion = json_decode($voucherPackageInclusion->getContent());
                    if($voucherPackageInclusion->message == 'Error'){ return $voucherPackageInclusion; }
                }
            }

            // Voucher Exclusion
            VoucherPackageExclusion::where('voucherId', $dining->voucherId)->delete();
            if(!empty($request->post('exclusions')))
            {
                for($x=0; $x<count($request->post('exclusions')); $x++)
                {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id
                    ]);
                    $voucherPackageExclusion = $this->voucherPackageExclusionController->store($this->voucherPackageInclusionRequest, $request->post('exclusions')[$x]);
                    $voucherPackageExclusion = json_decode($voucherPackageExclusion->getContent());
                    if($voucherPackageExclusion->message == 'Error'){ return $voucherPackageExclusion; }
                }
            }

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Update Dining",
                'description' => "Updated " . $dining->id . " in Dinings",
            ]);

            DB::commit();
            return response()->json(['message' => 'Dining Updated', 'id' => $id], 200);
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
            $dining = Dining::find($id);

            ActionHistory::create([
                'userId' => auth()->id(), 
                'action' => "Delete Dining",
                'description' => "Deleted " . $dining->id . " in Dinings",
            ]);

            $dining->delete();

            return response()->json(['message' => 'Dining Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }
}
