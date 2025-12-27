<?php

namespace App\Http\Controllers;

use App\Http\Requests\TravelPackageRequest;
use App\Http\Requests\VoucherImageRequest;
use App\Http\Requests\VoucherPackageInclusionRequest;
use App\Http\Requests\VoucherRequest;
use App\Models\ActionHistory;
use App\Models\TravelPackage;
use App\Models\TravelPackageImage;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\VoucherImage;
use App\Models\VoucherPackageExclusion;
use App\Models\VoucherPackageInclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TravelPackageController extends Controller
{
    public $voucherController;

    public $voucherRequest;

    public $voucherImageRequest;

    public $voucherImageController;

    public $voucherPackageInclusionController;

    public $voucherPackageInclusionRequest;

    public $voucherPackageExclusionController;

    public function __construct()
    {
        $this->voucherController = new VoucherController;
        $this->voucherRequest = new VoucherRequest;
        $this->voucherImageRequest = new VoucherImageRequest;
        $this->voucherImageController = new VoucherImageController;
        $this->voucherPackageInclusionRequest = new VoucherPackageInclusionRequest;
        $this->voucherPackageInclusionController = new VoucherPackageInclusionController;
        $this->voucherPackageExclusionController = new VoucherPackageExclusionController;
    }

    public function fetchAllTravelPackages(Request $request)
    {
        try {
            $travelPackages = TravelPackage::with('voucher')->with('merchant');

            if ($request->has('tourCategory')) {
                $travelPackages = $travelPackages->where('tourCategory', $request->input('tourCategory'));
            }
            if ($request->has('tourSubCategory')) {
                $travelPackages = $travelPackages->where('tourSubCategory', $request->input('tourSubCategory'));
            }
            if ($request->has('touristCategory')) {
                $travelPackages = $travelPackages->where('touristCategory', $request->input('touristCategory'));
            }

            $travelPackages = $travelPackages->get();

            return response()->json(['message' => 'success', 'travelPackages' => $travelPackages], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getActiveTravelPackages(Request $request)
    {
        try {

            $location = $request->location;
            $inclusions = $request->inclusions;
            $touristType = $request->touristType;
            $filter = $request->filter;
            $desiredDate = $request->has('desiredDate') ? date('Y-m-d', strtotime($request->desiredDate)) : date('Y-m-d');

            $query = TravelPackage::with('merchant')
                ->with('voucher', function ($query) {
                    $query->where('quantity', '>', 0);
                })
                ->whereIn('tourCategory', ['domestic', 'international'])
                ->whereHas('voucher', function ($query) use ($desiredDate) {
                    $query->where('validUntil', '>=', $desiredDate)
                        ->where('validFrom', '<=', $desiredDate)
                        ->where('status', 1)
                        ->where('quantity', '>', 0);
                })
                ->with('voucher.voucherImage', function ($q) {
                    $q->where('isPrimary', 1);
                })
                ->with('voucher.packageInclusion');

            if ($location != null && $location != 'Search All Location') {
                $query = $query->whereHas('voucher', function ($query) use ($location) {
                    $query->where('city', $location)->orWhere('country', $location);
                })->with('voucher.voucherImage');
            }

            if (! empty($inclusions)) {
                $query = $query->whereHas('voucher.packageInclusion', function ($query) use ($inclusions) {
                    $query->whereIn('voucherInclusionId', $inclusions);
                });
            }
            if (! empty($touristType)) {
                $query = $query->whereIn('touristCategory', $touristType);
            }
            if (! empty($filter)) {
                if (in_array('accommodation', $filter)) {
                    $query = $query->whereNotNull('accommodation');
                }
                if (in_array('transportations', $filter)) {
                    $query = $query->whereNotNull('transportations');
                }
            }

            if ($request->input('sortBy') != null) {
                $sort = explode('|', $request->input('sortBy'));
                if ($sort[1] == 'asc') {
                    // $travelPackages = $travelPackages->sortBy('voucher.price');
                    $query = $query->join('vouchers', 'travelPackages.voucherId', 'vouchers.id')->selectRaw('travelPackages.*')->orderBy('vouchers.price');
                } else {
                    // $travelPackages = $travelPackages->sortByDesc('voucher.price');
                    $query = $query->join('vouchers', 'travelPackages.voucherId', 'vouchers.id')->selectRaw('travelPackages.*')->orderByDesc('vouchers.price');
                }
            }
            $travelPackageCount = $query->count();
            $travelPackagePaginated = $query->paginate(12);

            $travelPackages = $query->get();
            $withAccommodation = $query->whereNotNull('accommodation')->get()->count();
            $withTransportation = $query->whereNotNull('transportation')->get()->count();
            $travelPackageIds = $travelPackages->pluck('voucherId');

            $gitCount = 0;
            $fitCount = 0;
            foreach ($travelPackages as $travelPackage) {
                if ($travelPackage['touristCategory'] == 'git') {
                    $gitCount++;
                } elseif ($travelPackage['touristCategory'] == 'fit') {
                    $fitCount++;
                }
            }

            $inclusionCount = VoucherPackageInclusion::whereIn('voucherId', $travelPackageIds)
                ->select('voucherInclusionId', DB::raw('count(id) as count'))
                ->groupBy('voucherInclusionId')
                ->get();

            $data = [
                'message' => 'success',
                'travelPackages' => $travelPackages,
                'gitCount' => $gitCount,
                'fitCount' => $fitCount,
                'withAccommodation' => $withAccommodation,
                'withTransportation' => $withTransportation,
                'inclusionCount' => $inclusionCount,
                'travelPackageCount' => $travelPackageCount,
                'travelPackagePaginated' => $travelPackagePaginated,
            ];

            if ($request->wantsJson()) {
                return response()->json($data, 200);
            } else {
                return $data;
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeTravelPackage(TravelPackageRequest $request)
    {
        try {
            DB::beginTransaction();
            // Voucher
            $this->voucherRequest->request->add([
                'voucherName' => $request->input('voucherName'),
                'categoryId' => VoucherCategory::tours(),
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

            // Travel Package
            $travelPackage = new TravelPackage([
                'voucherId' => $voucher->id,
                'merchantId' => $request->input('merchantId'),
                'touristCategory' => $request->input('touristCategory'),
                'tourCategory' => $request->input('tourCategory'),
                'tourSubCategory' => $request->input('tourSubCategory'),
                'accommodation' => $request->input('accommodation'),
                'transportation' => $request->input('transportation'),
                'itinerary' => $request->input('itinerary'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'slug' => $request->input('slug') ?: \Illuminate\Support\Str::slug($request->input('voucherName')) . '-' . uniqid(), // Ensure somewhat unique initially
            ]);

            // Check uniqueness properly
            $slug = $request->input('slug') ?: \Illuminate\Support\Str::slug($request->input('voucherName'));
            if (TravelPackage::where('slug', $slug)->exists()) {
                $slug .= '-' . uniqid();
            }
            $travelPackage->slug = $slug;

            $travelPackage->save();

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
                'action' => 'Add Travel Package',
                'description' => 'Added ' . $request->input('packageName') . ' in Travel Package',
            ]);
            DB::commit();

            return response()->json(['message' => 'Travel Package Created!', 'id' => $travelPackage->id], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTravelPackage($id)
    {
        try {
            if (!is_numeric($id)) {
                $tp = TravelPackage::where('slug', $id)->first();
                if ($tp) $id = $tp->id;
            }

            $travelPackage = TravelPackage::whereHas('voucher')->with('voucher', function ($query) {
                $query->where('status', 1)->whereDate('validUntil', '>=', date('Y-m-d'));
            })->with('merchant.merchantPolicy')
                ->with('merchant.merchantTermsAndConditions')
                ->with('voucher.voucherImage')
                ->with('voucher.packageInclusion.voucherInclusion')
                ->with('voucher.packageExclusion.voucherExclusion')
                ->find($id);

            return response()->json(['message' => 'success', 'travelPackage' => $travelPackage], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateTravelPackage($id, TravelPackageRequest $request)
    {
        //        try {
        DB::beginTransaction();
        $travelPackage = TravelPackage::find($id);
        // Voucher
        $this->voucherRequest->request->add([
            'voucherName' => $request->input('voucherName'),
            'categoryId' => VoucherCategory::tours(),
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

        $voucher = $this->voucherController->update($this->voucherRequest, $travelPackage->voucherId);
        $voucher = json_decode($voucher->getContent());
        if ($voucher->message == 'Error') {
            return $voucher;
        }

        // Travel Package
        $travelPackage->merchantId = $request->input('merchantId');
        $travelPackage->accommodation = $request->input('accommodation');
        $travelPackage->transportation = $request->input('transportation');
        $travelPackage->itinerary = $request->input('itinerary');
        $travelPackage->latitude = $request->input('latitude');
        $travelPackage->longitude = $request->input('longitude');

        $slug = $request->input('slug') ?? ($travelPackage->slug ?: \Illuminate\Support\Str::slug($request->input('voucherName')));
        if ($slug != $travelPackage->slug && TravelPackage::where('slug', $slug)->exists()) {
            return response()->json(['error' => 'Slug already exists'], 422);
        }
        $travelPackage->slug = $slug;

        $travelPackage->save();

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

        // Voucher Image
        $images = VoucherImage::where('voucherId', $travelPackage->voucherId)->get();
        $ctr = 0;
        foreach ($images as $image) {
            if ($request->input('toDelete')[$ctr] == 1) {
                $this->voucherImageController->deleteImage($image->id);
            } else {
                // set the primary image
                $image->isPrimary = $request->input('primaryImageIndex') == $ctr; // if primaryImageIndex is equal to $ctr
                $image->save();
            }
            $ctr++;
        }

        // Voucher Inclusion
        VoucherPackageInclusion::where('voucherId', $travelPackage->voucherId)->delete();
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
        VoucherPackageExclusion::where('voucherId', $travelPackage->voucherId)->delete();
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
            'action' => 'Add Travel Package',
            'description' => 'Added ' . $request->input('packageName') . ' in Travel Package',
            'action' => 'Add Travel Package',
            'description' => 'Added ' . $request->input('packageName') . ' in Travel Package',
        ]);
        DB::commit();

        return response()->json(['message' => 'Travel Package Updated!', 'id' => $travelPackage->id], 200);
        //        } catch (\Exception $e) {
        //            return response()->json(['error' => $e->getMessage()], 500);
        //        }
    }

    public function deleteTravelPackage($id)
    {
        try {
            TravelPackageImage::where('travelPackageId', $id)->delete();
            $travelPackage = TravelPackage::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Travel Package',
                'description' => 'Deleted ' . $travelPackage->packageName . ' in Travel Package',
            ]);

            $travelPackage->delete();

            return response()->json(['message' => 'Travel Package Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateTravelPackage($id)
    {
        try {
            TravelPackageImage::where('travelPackageId', $id)->update(['status' => 1]);

            $travelPackage = TravelPackage::find($id);
            $travelPackage->status = 1;

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Activate Travel Package',
                'description' => 'Activated ' . $travelPackage->packageName . ' in Travel Package',
            ]);

            $travelPackage->save();

            return response()->json(['message' => 'Travel Package Activated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateTravelPackage($id)
    {
        try {
            TravelPackageImage::where('travelPackageId', $id)->update(['status' => 0]);
            $travelPackage = TravelPackage::find($id);
            $travelPackage->status = 0;

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Unactivate Travel Package',
                'description' => 'Unactivated ' . $travelPackage->packageName . ' in Travel Package',
            ]);

            $travelPackage->save();

            return response()->json(['message' => 'Travel Package Deactivated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewTravelPackage()
    {
        try {
            $travelPackageTotalCount = TravelPackage::count();
            $travelPackageNewCount = TravelPackage::where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->where('created_at', '<=', date('Y-m-d 23:59:59'))->count();

            $travelPackageMonthlyTotalCount = [];
            $travelPackageMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for ($i = 1; $i <= $currentMonth; $i++) {
                $indexPadded = sprintf('%02d', $i);
                $travelPackageMonthlyNewCount[$i - 1] = TravelPackage::whereYear('created_at', date('Y'))->whereMonth('created_at', $indexPadded)->count();
                $travelPackageMonthlyTotalCount[$i - 1] = TravelPackage::where('created_at', '<=', date('Y-' . $indexPadded . '-t'))->count();
                $months[$i - 1] = date('M', mktime(0, 0, 0, $indexPadded, 10));
            }

            $activeTravelPackageCount = TravelPackage::where('status', 1)->count();
            $inactiveTravelPackageCount = TravelPackage::where('status', 0)->count();
            $activePercentage = $travelPackageTotalCount > 0 ? $activeTravelPackageCount / $travelPackageTotalCount * 100 : 0;
            $inactivePercentage = $travelPackageTotalCount > 0 ? $inactiveTravelPackageCount / $travelPackageTotalCount * 100 : 0;

            return response()->json([
                'message' => 'success',
                'travelPackageTotalCount' => $travelPackageTotalCount,
                'travelPackageNewCount' => $travelPackageNewCount,
                'travelPackageMonthlyTotalCount' => $travelPackageMonthlyTotalCount,
                'travelPackageMonthlyNewCount' => $travelPackageMonthlyNewCount,
                'months' => $months,
                'activeTravelPackageCount' => $activeTravelPackageCount,
                'inactiveTravelPackageCount' => $inactiveTravelPackageCount,
                'activePercentage' => round($activePercentage),
                'inactivePercentage' => round($inactivePercentage),
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchTopPackages()
    {
        try {
            // $travelPackages = TravelPackage::with('travelAgency')->groupBy('country')->limit(5);
            $travelPackages = TravelPackage::with('travelAgency')->with('image', function ($query) {
                $query->where('isPrimary', 1);
            })->where('status', 1)->limit(5)->get();

            return response()->json(['message' => 'success', 'travelPackages' => $travelPackages], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchTravelDestinations()
    {
        try {
            $destinations = TravelPackage::where('status', 1)->groupBy('country')->orderBy('country', 'ASC')->get();

            return response()->json(['message' => 'success', 'destinations' => $destinations], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTourLocation(Request $request)
    {
        try {
            $tourLocations = Voucher::whereHas('travelPackage')
                ->select('city', 'country', \DB::raw('MAX(id) as id'))
                ->groupBy('city', 'country')  // Group by both city and country
                ->orderBy('city', 'ASC')
                ->get();

            if ($request->wantsJson()) {
                return response()->json(['message' => 'success', 'tourLocations' => $tourLocations], 200);
            } else {
                return $tourLocations;
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function checkAvailability($id, $noOfVouchers)
    {
        try {
            $voucher = Voucher::find($id);
            if ($voucher->quantity < $noOfVouchers) {
                return response()->json(['message' => 'Validation Error', 'errors' => ['availability' => ['Quantity exceed the availability of this tour package.']]]);
            }

            return response()->json(['message' => 'success', 'voucher' => $voucher], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
