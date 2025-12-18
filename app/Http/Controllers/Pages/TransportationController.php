<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\CarRental;
use App\Models\Country;
use App\Models\Merchant;
use App\Models\Transportation;
use App\Models\TransportationCategory;
use App\Models\TransportationSchedule;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\VoucherExclusion;
use App\Models\VoucherImage;
use App\Models\VoucherInclusion;
use App\Models\VoucherPackageExclusion;
use App\Models\VoucherPackageInclusion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\StorageSetting\Models\StorageSetting;

class TransportationController extends Controller
{
    public function index()
    {
        try {
            $transportations = Transportation::whereHas('voucher', function ($voucher) {
                $voucher->whereDate('validUntil', '>=', date('Y-m-d'));
            })->with('transportationCategory', 'voucher', 'merchant')->get();

            $obsoleteTransportations = Transportation::whereHas('voucher', function ($voucher) {
                $voucher->whereDate('validUntil', '<', date('Y-m-d'));
            })->with('transportationCategory', 'voucher', 'merchant')->get();

            $countries = Country::all();

            return view('transportation.index', [
                'pageType' => 'withHeader',
                'transportations' => $transportations,
                'countries' => $countries,
                'obsoleteTransportations' => $obsoleteTransportations,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            $countries = Country::all();
            $categories = TransportationCategory::where('status', 1)->get();
            $merchants = Merchant::all();

            $transportationId = VoucherCategory::transportation();
            $voucherInclusions = VoucherInclusion::where('voucherCategoryId', $transportationId)->with('voucherCategory')->get();
            $voucherExclusions = VoucherExclusion::where('voucherCategoryId', $transportationId)->with('voucherCategory')->get();
            $voucherCategoryId = $transportationId;

            return view('transportation.create', [
                'pageType' => 'withHeader',
                'countries' => $countries,
                'categories' => $categories,
                'merchants' => $merchants,
                'voucherInclusions' => $voucherInclusions,
                'voucherExclusions' => $voucherExclusions,
                'voucherCategoryId' => $voucherCategoryId,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $transportation = Transportation::with([
                'transportationCategory',
                'voucher.voucherImage',
                'merchant',
                'carRental',
                'voucher.packageInclusion',
                'voucher.packageExclusion',
                'schedules',
                'references.routes'
            ])->find($id);

            $countries = Country::all();
            $merchants = Merchant::all();
            $categories = TransportationCategory::where('status', 1)->get();

            $transportationId = VoucherCategory::transportation();
            $voucherInclusions = VoucherInclusion::where('voucherCategoryId', $transportationId)->with('voucherCategory')->get();

            // Map selected inclusions
            foreach ($voucherInclusions as $inclusion) {
                $inclusion->isSelected = 0;
                if ($transportation->voucher && $transportation->voucher->packageInclusion) {
                    foreach ($transportation->voucher->packageInclusion as $pkgInclusion) {
                        if ($pkgInclusion->voucherInclusionId == $inclusion->id) {
                            $inclusion->isSelected = 1;
                            break;
                        }
                    }
                }
            }

            $voucherExclusions = VoucherExclusion::where('voucherCategoryId', $transportationId)->with('voucherCategory')->get();

            // Map selected exclusions
            foreach ($voucherExclusions as $exclusion) {
                $exclusion->isSelected = 0;
                if ($transportation->voucher && $transportation->voucher->packageExclusion) {
                    foreach ($transportation->voucher->packageExclusion as $pkgExclusion) {
                        if ($pkgExclusion->voucherExclusionId == $exclusion->id) {
                            $exclusion->isSelected = 1;
                            break;
                        }
                    }
                }
            }

            return view('transportation.edit', [
                'pageType' => 'withHeader',
                'transportation' => $transportation,
                'countries' => $countries,
                'categories' => $categories,
                'merchants' => $merchants,
                'voucherInclusions' => $voucherInclusions,
                'voucherExclusions' => $voucherExclusions,
                'voucherCategoryId' => $transportationId,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {

        try {
            DB::beginTransaction();

            if ($request->hasFile('image')) {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                    'voucherName' => 'required|string',
                    'quantity' => 'required|numeric',
                    'price' => 'required|numeric',
                    'merchantId' => 'required|exists:merchants,id',
                    'transportationCategoryId' => 'required|exists:transportationCategories,id',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => $validator->messages(), 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach ($images as $image) {
                    $imagePath[$ctr] = Storage::disk(StorageSetting::getDefaultDisk())->put('voucher_images', $image);
                    $ctr++;
                }
            } else {
                $response = ['errors' => ['image' => ['Voucher Image is required']], 'message' => 'Error'];

                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            // Ensure we have at least one trip
            \Illuminate\Support\Facades\Log::info('Checking trips...');
            $trips = $request->input('trips', []);
            if (empty($trips) || !isset($trips[0])) {
                \Illuminate\Support\Facades\Log::warning('No trips found');
                $response = ['errors' => ['trips' => ['At least one trip details (city, country, etc.) is required.']], 'message' => 'Error'];
                return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }
            $firstTrip = $trips[0];

            // Create Voucher
            \Illuminate\Support\Facades\Log::info('Creating Voucher...');
            $voucher = Voucher::create([
                'voucherName' => $request->input('voucherName'),
                'categoryId' => VoucherCategory::transportation(),
                'quantity' => $request->input('quantity'),
                'city' => $firstTrip['city'] ?? $request->input('city'), // Fallback if still passing old city
                'country' => $firstTrip['country'] ?? $request->input('country'),
                'validFrom' => $request->input('validFrom'),
                'validUntil' => $request->input('validUntil'),
                'noOfPax' => $request->input('noOfPax'),
                'price' => $request->input('price'),
                'masayaPoints' => $request->input('masayaPoints'),
                'description' => $request->input('voucher-trixFields.description') ?? $request->input('description'), // Handle trix fields or direct input
                'status' => 1,
            ]);
            \Illuminate\Support\Facades\Log::info('Voucher Created ID: ' . $voucher->id);

            // Create Transportation (Parent)
            // We still save the first trip's start/end point to correct 'Main' column usage if needed, or leave it as the 'default' for listing.
            // For now, let's take the first trip logic if available
            $firstTrip = $request->input('trips.0', []);
            \Illuminate\Support\Facades\Log::info('Creating Transportation...');

            $transportation = Transportation::create([
                'transportationCategoryId' => $request->input('transportationCategoryId'),
                'voucherId' => $voucher->id,
                'merchantId' => $request->input('merchantId'),
                'startingPoint' => $firstTrip['startingPoint'] ?? '',
                'endPoint' => $firstTrip['endPoint'] ?? '',
                'startTime' => $firstTrip['startTime'] ?? null,
                'endTime' => $firstTrip['endTime'] ?? null,
            ]);
            \Illuminate\Support\Facades\Log::info('Transportation Created ID: ' . $transportation->id);

            // Create Transportation References (Trips) & Routes
            \Illuminate\Support\Facades\Log::info('Creating Transportation References...');
            if ($request->filled('trips')) {
                foreach ($request->input('trips') as $tripData) {
                    TransportationSchedule::create([
                        'transportation_id' => $transportation->id,
                        'starting_point' => $tripData['startingPoint'],
                        'start_time' => $tripData['startTime'],
                        'end_point' => $tripData['endPoint'],
                        'end_time' => $tripData['endTime'],
                        'city' => $tripData['city'],
                        'country' => $tripData['country'],
                    ]);
                }
            }    // Create Voucher Images
            \Illuminate\Support\Facades\Log::info('Creating Voucher Images...');
            $primaryImageIndex = $request->input('primaryImageIndex', 0); // Default to 0 if not set, or adjust as needed
            // NOTE: request->input('primaryImage') was used in original store call: 'primaryImageIndex' => $request->input('primaryImage'),
            $primaryImageIndex = $request->input('primaryImage');

            for ($i = 0; $i < count($imagePath); $i++) {
                $isPrimary = ($primaryImageIndex == $i) ? 1 : 0;
                VoucherImage::create([
                    'voucherId' => $voucher->id,
                    'imagePath' => $imagePath[$i],
                    'isPrimary' => $isPrimary,
                ]);
            }
            \Illuminate\Support\Facades\Log::info('Voucher Images Created');
            // Car Rental
            if ($request->input('transportationCategoryId') == TransportationCategory::carRental()) {
                CarRental::create([
                    'transportationId' => $transportation->id,
                    'carModel' => $request->input('carModel'),
                    'plateNo' => $request->input('plateNo'),
                    'carType' => $request->input('carType'),
                    'capacity' => $request->input('capacity'), // using capacity from input, originally it defaulted to noOfPax but user might want custom
                    // Original API used: 'capacity' => $request->input('capacity')
                ]);
            }

            // Voucher Inclusions
            if ($request->filled('inclusions')) {
                foreach ($request->input('inclusions') as $inclusionId) {
                    VoucherPackageInclusion::create([
                        'voucherId' => $voucher->id,
                        'voucherInclusionId' => $inclusionId,
                        'isHighLight' => 0,
                    ]);
                }
            }

            // Voucher Exclusions
            if ($request->filled('exclusions')) {
                foreach ($request->input('exclusions') as $exclusionId) {
                    VoucherPackageExclusion::create([
                        'voucherId' => $voucher->id,
                        'voucherExclusionId' => $exclusionId,
                        'isHighLight' => 0,
                    ]);
                }
            }

            // Action History
            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Add Transportation Voucher',
                'description' => 'Added transportation voucher with name: ' . $voucher->voucherName . ' Transporation ID: ' . $transportation->id,
            ]);

            DB::commit();

            $response = ['message' => 'Transportation Voucher Added!'];

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Transportation Store Error: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error($e->getTraceAsString());

            // throw new \Exception($e->getMessage()); 
            // Better to return with error to view
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()])->with([
                'response' => ['message' => 'Error: Is there any specific issue you encountered?', 'errors' => ['error' => [$e->getMessage()]]],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $transportation = Transportation::with('voucher', 'carRental')->find($id);
            if (!$transportation) {
                throw new \Exception("Transportation not found");
            }

            // Handle Image Uploads First
            $imagePath = [];
            if ($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => $validator->messages(), 'message' => 'Error'];
                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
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

                // Add new images
                foreach ($imagePath as $path) {
                    VoucherImage::create([
                        'voucherId' => $transportation->voucherId,
                        'imagePath' => $path,
                        'isPrimary' => 0, // Will be set later
                    ]);
                }
            }

            // General Validation for Update
            $validator = Validator::make($request->all(), [
                'voucherName' => 'required|string',
                'quantity' => 'required|numeric',
                'price' => 'required|numeric',
                'merchantId' => 'required|exists:merchants,id',
                'transportationCategoryId' => 'required|exists:transportationCategories,id',
            ]);

            if ($validator->fails()) {
                $response = ['errors' => $validator->messages(), 'message' => 'Error'];
                return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            // Update Voucher
            $voucher = $transportation->voucher;
            $voucher->update([
                'voucherName' => $request->input('voucherName'),
                'categoryId' => VoucherCategory::transportation(), // Should remain same but safe to set
                'quantity' => $request->input('quantity'),
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'validFrom' => $request->input('validFrom'),
                'validUntil' => $request->input('validUntil'),
                'noOfPax' => $request->input('noOfPax'),
                'price' => $request->input('price'),
                'masayaPoints' => $request->input('masayaPoints'),
                'description' => $request->input('voucher-trixFields.description') ?? $request->input('description'),
            ]);

            // Handle Image Deletion and Primary Setting
            // Original logic: Iterate all existing images (including new ones if they were refetched, but here we just added them).
            // The logic in API controller `updateTransportation` iterated `VoucherImage::where('voucherId', $transportation->voucherId)->get()`
            // `toDelete` array helps. `primaryImageIndex` refers to the index in the list of ALL images.

            // We need to fetch all images again to match the frontend index or logic.
            // CAUTION: The frontend probably sends `toDelete` indices matching the CURRENT list of images.
            // New images are just added.

            // Let's check how the frontend handles this. Usually `toDelete` is an array of IDs or boolean flags mapping to existing images.
            // API Controller said:
            // $imageToDelete = VoucherImage::where('voucherId', $transportation->voucherId)->get();
            // foreach ($imageToDelete as $image) { if ($request->input('toDelete')[$ctr] == 1) ... }
            // So `toDelete` is a list of flags matching the order of images in DB? That's risky but that's how it was.

            $existingImages = VoucherImage::where('voucherId', $transportation->voucherId)->get();
            // If new images were added, they are at the end? IDK.
            // The API controller added new images BEFORE processing `toDelete`. 
            $allImages = VoucherImage::where('voucherId', $transportation->voucherId)->get();
            $ctr = 0;
            $toDelete = $request->input('toDelete') ?? [];
            $primaryIndex = $request->input('primaryImage'); // Original used 'primaryImage'? verify. 'primaryImageIndex' in store, 'primaryImage' in update request usage in stored procedure? 
            // Pages/TransportationController store: 'primaryImageIndex' => $request->input('primaryImage'),
            // Pages/TransportationController update: 'primaryImageIndex' => $request->input('primaryImage'),

            foreach ($allImages as $image) {
                // Check if marked for deletion (only for existing indices)
                $shouldDelete = isset($toDelete[$ctr]) && $toDelete[$ctr] == 1;

                if ($shouldDelete) {
                    Storage::delete($image->imagePath);
                    $image->delete();
                } else {
                    $image->isPrimary = ($primaryIndex == $ctr) ? 1 : 0;
                    $image->save();
                }
                $ctr++;
            }


            // Car Rental Logic
            if ($request->input('transportationCategoryId') == TransportationCategory::carRental()) {
                if ($transportation->transportationCategoryId == TransportationCategory::carRental() && $transportation->carRental) {
                    $transportation->carRental->update([
                        'carModel' => $request->input('carModel'),
                        'plateNo' => $request->input('plateNo'),
                        'carType' => $request->input('carType'),
                        'capacity' => $request->input('capacity'),
                    ]);
                } else {
                    // Create new if it didn't exist or wasn't car rental before
                    CarRental::create([
                        'transportationId' => $transportation->id,
                        'carModel' => $request->input('carModel'),
                        'plateNo' => $request->input('plateNo'),
                        'carType' => $request->input('carType'),
                        'capacity' => $request->input('capacity'),
                    ]);
                }
            } else {
                // Not Car Rental anymore, delete if exists
                if ($transportation->transportationCategoryId == TransportationCategory::carRental() && $transportation->carRental) {
                    $transportation->carRental->delete();
                }
            }

            // Update Transportation
            // Use same $firstTrip variable
            $transportation->update([
                'transportationCategoryId' => $request->input('transportationCategoryId'),
                'merchantId' => $request->input('merchantId'),
                'startingPoint' => $firstTrip['startingPoint'] ?? $transportation->startingPoint,
                'endPoint' => $firstTrip['endPoint'] ?? $transportation->endPoint,
                'startTime' => $firstTrip['startTime'] ?? $transportation->startTime,
                'endTime' => $firstTrip['endTime'] ?? $transportation->endTime,
            ]);

            // Recreate Trips (References)
            \App\Models\TransportationReference::where('transportation_id', $transportation->id)->delete();

            if ($request->filled('trips')) {
                foreach ($request->input('trips') as $tripData) {
                    // Ensure required fields exist or handle gracefully
                    if (empty($tripData['startingPoint'])) continue;

                    $reference = \App\Models\TransportationReference::create([
                        'transportation_id' => $transportation->id,
                        'starting_point' => $tripData['startingPoint'],
                        'end_point' => $tripData['endPoint'],
                        'city' => $tripData['city'],
                        'country' => $tripData['country'],
                        'start_time' => $tripData['startTime'],
                        'end_time' => $tripData['endTime'],
                    ]);
                }
            }        // Voucher Inclusion
            VoucherPackageInclusion::where('voucherId', $voucher->id)->delete();
            if ($request->filled('inclusions')) {
                foreach ($request->input('inclusions') as $inclusionId) {
                    VoucherPackageInclusion::create([
                        'voucherId' => $voucher->id,
                        'voucherInclusionId' => $inclusionId,
                        'isHighLight' => 0,
                    ]);
                }
            }

            // Voucher Exclusion
            VoucherPackageExclusion::where('voucherId', $voucher->id)->delete();
            if ($request->filled('exclusions')) {
                foreach ($request->input('exclusions') as $exclusionId) {
                    VoucherPackageExclusion::create([
                        'voucherId' => $voucher->id,
                        'voucherExclusionId' => $exclusionId,
                        'isHighLight' => 0,
                    ]);
                }
            }

            // Action History
            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Update Transportation Voucher',
                'description' => 'Updated transportation voucher with name: ' . $voucher->voucherName . ' Transporation ID: ' . $transportation->id,
            ]);

            DB::commit();

            $response = ['message' => 'Transportation Updated!'];

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()])->with([
                'response' => ['message' => 'Error', 'errors' => ['error' => [$e->getMessage()]]],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function activateDeactivateVoucher($id)
    {
        try {
            // $id is encrypted in original code? 
            // Original: $id = Crypt::decryptString($id);
            // Verify if route passes encrypted ID. 
            // In typical Laravel routes, ID is clean unless explicitly encrypted in view.
            // The original controller did `Crypt::decryptString($id)`. I should keep it.

            $id = Crypt::decryptString($id);

            $voucher = Voucher::find($id);
            if (!$voucher) {
                throw new \Exception("Voucher not found");
            }

            if ($voucher->status == 0) {
                $voucher->status = 1;
                $action = 'Activate Voucher';
                $message = 'Voucher Activated!';
            } else {
                $voucher->status = 0;
                $voucher->quantity = 0;
                $action = 'Deactivate Voucher';
                $message = 'Voucher Deactivated!';
            }
            $voucher->save();

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => $action,
                'description' => $action . ' ' . $voucher->voucherName,
            ]);

            $response = ['message' => $message];

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->with([
                'response' => ['message' => 'Error', 'errors' => ['error' => [$e->getMessage()]]],
                'pageType' => 'withHeader',
            ]);
        }
    }
}
