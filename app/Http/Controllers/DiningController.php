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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Dining\Models\Restaurant;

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
        $this->voucherRequest = new VoucherRequest;
        $this->voucherController = new VoucherController;
        $this->voucherImageRequest = new VoucherImageRequest;
        $this->voucherImageController = new VoucherImageController;
        $this->voucherPackageInclusionRequest = new VoucherPackageInclusionRequest;
        $this->voucherPackageInclusionController = new VoucherPackageInclusionController;
        $this->voucherPackageExclusionController = new VoucherPackageExclusionController;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $diningsActive = Dining::with('voucher')->with('merchant')->whereHas('voucher', function ($query) {
                $query->whereDate('validUntil', '>=', date('Y-m-d'));
            })->get();

            $diningsUnactive = Dining::with('voucher')->with('merchant')->whereHas('voucher', function ($query) {
                $query->whereDate('validUntil', '<', date('Y-m-d'));
            })->get();

            return response()->json(['message' => 'success', 'diningsActive' => $diningsActive, 'diningsUnactive' => $diningsUnactive], 200);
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
    public function store(DiningRequest $request)
    {
        try {
            DB::beginTransaction();
            // Voucher
            $this->voucherRequest->request->add([
                'voucherName' => $request->input('voucherName'),
                'categoryId' => VoucherCategory::dining(),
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
            if ($voucher->message == 'Error') {
                return $voucher;
            }

            $dining = new Dining([
                'voucherId' => $voucher->id,
                'merchantId' => $request->input('merchantId'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
            ]);

            $dining->save();

            // Voucher Image
            $this->voucherImageRequest->request->add([
                'imagePath' => $request->input('imagePath'),
                'voucherId' => $voucher->id,
                'primaryImageIndex' => $request->input('primaryImageIndex'),
            ]);
            $voucherImage = $this->voucherImageController->storeVoucherImage($this->voucherImageRequest);
            $voucherImage = json_decode($voucherImage->getContent());
            if ($voucherImage->message == 'Error') {
                return $voucherImage;
            }

            // Voucher Inclusion
            if (! empty($request->input('inclusions'))) {
                for ($x = 0; $x < count($request->input('inclusions')); $x++) {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id,
                    ]);
                    $voucherPackageInclusion = $this->voucherPackageInclusionController->store($this->voucherPackageInclusionRequest, $request->input('inclusions')[$x]);
                    $voucherPackageInclusion = json_decode($voucherPackageInclusion->getContent());
                    if ($voucherPackageInclusion->message == 'Error') {
                        return $voucherPackageInclusion;
                    }
                }
            }

            // Voucher Exclusion
            if (! empty($request->input('exclusions'))) {
                for ($x = 0; $x < count($request->input('exclusions')); $x++) {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id,
                    ]);
                    $voucherPackageExclusion = $this->voucherPackageExclusionController->store($this->voucherPackageInclusionRequest, $request->input('exclusions')[$x]);
                    $voucherPackageExclusion = json_decode($voucherPackageExclusion->getContent());
                    if ($voucherPackageExclusion->message == 'Error') {
                        return $voucherPackageExclusion;
                    }
                }
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Dining',
                'description' => 'Added '.$dining->id.' in Dinings',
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
     * Update the specified resource in storage-setting.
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
            $dining->merchantId = $request->input('merchantId');
            $dining->latitude = $request->input('latitude');
            $dining->longitude = $request->input('longitude');
            $dining->save();

            $voucher = Voucher::find($dining->voucherId);
            $voucher->voucherName = $request->input('voucherName');
            $voucher->quantity = $request->input('quantity');
            $voucher->city = $request->input('city');
            $voucher->country = $request->input('country');
            $voucher->validFrom = $request->input('validFrom');
            $voucher->validUntil = $request->input('validUntil');
            $voucher->noOfPax = $request->input('noOfPax');
            $voucher->quantity = $request->input('quantity');
            $voucher->price = $request->input('price');
            $voucher->masayaPoints = $request->input('masayaPoints');
            $voucher->description = $request->input('description');

            $voucher->save();

            // Voucher Image
            $this->voucherImageRequest->request->add([
                'imagePath' => $request->input('imagePath'),
                'voucherId' => $voucher->id,
                'primaryImageIndex' => -1, // just add images
            ]);
            $voucherImage = $this->voucherImageController->storeVoucherImage($this->voucherImageRequest);
            $voucherImage = json_decode($voucherImage->getContent());
            if ($voucherImage->message == 'Error') {
                return $voucherImage;
            }

            $imageToDelete = VoucherImage::where('voucherId', $dining->voucherId)->get();
            $ctr = 0;
            foreach ($imageToDelete as $image) {
                if ($request->input('toDelete')[$ctr] == 1) {
                    Storage::delete($image['imagePath']);
                    $image->delete();
                } else {
                    // set the primary image
                    $image->isPrimary = $request->input('primaryImageIndex') == $ctr; // if primaryImageIndex is equal to $ctr
                    $image->save();
                }

                $ctr++;
            }

            // Voucher Inclusion
            VoucherPackageInclusion::where('voucherId', $dining->voucherId)->delete();
            if (! empty($request->input('inclusions'))) {
                for ($x = 0; $x < count($request->input('inclusions')); $x++) {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id,
                    ]);
                    $voucherPackageInclusion = $this->voucherPackageInclusionController->store($this->voucherPackageInclusionRequest, $request->input('inclusions')[$x]);
                    $voucherPackageInclusion = json_decode($voucherPackageInclusion->getContent());
                    if ($voucherPackageInclusion->message == 'Error') {
                        return $voucherPackageInclusion;
                    }
                }
            }

            // Voucher Exclusion
            VoucherPackageExclusion::where('voucherId', $dining->voucherId)->delete();
            if (! empty($request->input('exclusions'))) {
                for ($x = 0; $x < count($request->input('exclusions')); $x++) {
                    $this->voucherPackageInclusionRequest->request->add([
                        'isHighlight' => 0,
                        'voucherId' => $voucher->id,
                    ]);
                    $voucherPackageExclusion = $this->voucherPackageExclusionController->store($this->voucherPackageInclusionRequest, $request->input('exclusions')[$x]);
                    $voucherPackageExclusion = json_decode($voucherPackageExclusion->getContent());
                    if ($voucherPackageExclusion->message == 'Error') {
                        return $voucherPackageExclusion;
                    }
                }
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Dining',
                'description' => 'Updated '.$dining->id.' in Dinings',
            ]);

            DB::commit();

            return response()->json(['message' => 'Dining Updated', 'id' => $id], 200);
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
            $dining = Dining::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Dining',
                'description' => 'Deleted '.$dining->id.' in Dinings',
            ]);

            $dining->delete();

            return response()->json(['message' => 'Dining Deleted', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function fetchRestaurants()
    {
        try {
            $restaurants = Restaurant::get();

            return response()->json(['message' => 'success', 'restaurants' => $restaurants], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
