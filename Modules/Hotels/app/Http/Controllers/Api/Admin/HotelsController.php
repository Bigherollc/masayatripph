<?php
namespace Modules\Hotels\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelPropertyType;
use Illuminate\Http\Request;
use Modules\Hotels\Transformers\HotelResource;
use Modules\Hotels\Services\HotelQueryService;
use Illuminate\Http\JsonResponse;

use App\Http\Requests\CancellationPolicyRequest;
use App\Http\Requests\HotelContactPersonRequest;
use App\Http\Requests\HotelRequest;
use App\Http\Requests\TermsAndConditionsRequest;
use App\Models\ActionHistory;
use App\Models\FacilityCategory;
use App\Models\HotelFacility;
use App\Models\HotelImage;
use App\Models\Room;
use App\Models\UserRole;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\VoucherHighlight;
use App\Models\VoucherImage;
use App\Services\HotelServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;

use App\Models\CancellationPolicy;
use App\Models\TransactionStatus;
use Carbon\Carbon;
use Modules\EmailTemplates\Events\HotelBooking;
use Modules\Hotels\Repositories\HotelRepository;
use Modules\PaymentGateways\Models\PaymentGateway;
use Modules\PaymentGateway\Models\PaymentMethod;

class HotelsController extends Controller
{
    protected HotelQueryService $hotelQueryService;
    public function __construct(HotelQueryService $hotelQueryService)
    {
        $this->hotelQueryService = $hotelQueryService;
    }
    public function fetch(Request $request): JsonResponse
    {
        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        $query = $this->hotelQueryService->buildQuery($request->except(['perPage', 'page']));

        $data = $query->orderBy('id', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json($data, 200, [], JSON_PRETTY_PRINT);
    }

    public function fetchAllHotel()
    {
        try {
            $hotels = Hotel::with('contactPerson.hotel')->with('hotelFacility.facility')->get();

            return response()->json(['message' => 'success', 'hotels' => $hotels], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllHotelByProperty($id, Request $request)
    {
        try {
            $hotels = Hotel::with('contactPerson.hotel')->with('propertyType')->with('hotelFacility.facility');
            if ($id != null) {
                $hotels = $hotels->where('propertyTypeId', $id);
            }

            $hotels = $hotels->get();

            if ($request->wantsJson()) {
                return response()->json(['message' => 'success', 'hotels' => $hotels], 200);
            } else {
                return $hotels;
            }

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewHotel()
    {
        try {
            $hotelTotalCount = Hotel::count();
            $hotelNewCount = Hotel::where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->where('created_at', '<=', date('Y-m-d 23:59:59'))->count();

            $hotelMonthlyTotalCount = [];
            $hotelMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for ($i = 1; $i <= $currentMonth; $i++) {
                $indexPadded = sprintf('%02d', $i);
                $hotelMonthlyNewCount[$i - 1] = Hotel::whereYear('created_at', date('Y'))->whereMonth('created_at', $indexPadded)->count();
                $hotelMonthlyTotalCount[$i - 1] = Hotel::where('created_at', '<=', date('Y-'.$indexPadded.'-t'))->count();
                $months[$i - 1] = date('M', mktime(0, 0, 0, $indexPadded, 10));
            }

            return response()->json([
                'message' => 'success',
                'hotelTotalCount' => $hotelTotalCount,
                'hotelNewCount' => $hotelNewCount,
                'hotelMonthlyTotalCount' => $hotelMonthlyTotalCount,
                'hotelMonthlyNewCount' => $hotelMonthlyNewCount,
                'months' => $months,

            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeHotel(HotelRequest $request,
        HotelServices $hotelServices,
        HotelContactPersonRequest $hotelContactPersonRequest,
        CancellationPolicyRequest $cancellationPolicyRequest,
        TermsAndConditionsRequest $termsAndConditionsRequest)
    {
        try {
            DB::beginTransaction();
            $hotel = new Hotel([
                'propertyTypeId' => $request->input('propertyTypeId'),
                'hotelName' => $request->input('hotelName'),
                'contactNumber' => $request->input('contactNumber'),
                'email' => $request->input('email'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'country' => $request->input('country'),
                'starRating' => $request->input('starRating'),
                'contractExpiration' => $request->input('contractExpiration'),
                'contract' => $request->input('contract'),
                'minimumRate' => $request->input('minimumRate'),
                'description' => $request->input('description'),
                'status' => 1,
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'checkIn' => $request->input('checkIn'),
                'checkOut' => $request->input('checkOut'),
            ]);
            $hotel->save();

            for ($i = 0; $i < count($request->input('imagePath')); $i++) {
                $isPrimary = $request->input('primaryImageIndex') == $i ? 1 : 0;
                $hotelImage = new HotelImage([
                    'hotelId' => $hotel->id,
                    'imagePath' => $request->input('imagePath')[$i],
                    'isPrimary' => $isPrimary,
                ]);

                $hotelImage->save();
            }

            if (! empty($request->input('hotelFacility'))) {
                for ($j = 0; $j < count($request->input('hotelFacility')); $j++) {
                    $hotelFacility = new HotelFacility([
                        'hotelId' => $hotel->id,
                        'facilityId' => $request->input('hotelFacility')[$j],
                    ]);

                    $hotelFacility->save();
                }
            }

            if (! empty($request->input('isHighlight'))) {
                for ($k = 0; $k < count($request->input('isHighlight')); $k++) {
                    $highlight = HotelFacility::where('facilityId', $request->input('isHighlight')[$k])->where('hotelId', $hotel->id)->first();
                    $highlight->isHighlight = 1;
                    $highlight->save();
                }
            }

            $hotelContactPerson = $hotelServices->storeContact($hotelContactPersonRequest, $hotel->id);
            $cancellationPolicy = $hotelServices->saveCancellationPolicy($cancellationPolicyRequest, $hotel->id);
            $termsAndConditions = $hotelServices->saveTermsAndConditions($termsAndConditionsRequest, $hotel->id);

            if ($hotelContactPerson != 'OK') {
                return $hotelContactPerson;
            }

            if ($cancellationPolicy != 'OK') {
                return $cancellationPolicy;
            }

            if ($termsAndConditions != 'OK') {
                return $termsAndConditions;
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Hotel',
                'description' => 'Added '.$request->input('hotelName').' in Hotels',
            ]);

            DB::commit();

            return response()->json(['message' => 'Hotel Created!', 'id' => $hotel->id], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotel($id)
    {
        try {
            $hotel = Hotel::with('contactPerson')->with('contactPerson.user.hotelUser', function ($query) use ($id) {
                $query->where('hotelId', $id);
            })
                ->with('propertyType')
                ->with('hotelImage')
                ->with('hotelFacility.facility')
                ->with('cancellation')
                ->with('termsAndConditions')
                ->where('id', $id)
                ->first();

            return response()->json(['message' => 'success', 'hotel' => $hotel], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateHotel(HotelRequest $request, HotelServices $hotelServices, HotelContactPersonRequest $hotelContactPersonRequest, CancellationPolicyRequest $cancellationPolicyRequest, TermsAndConditionsRequest $termsAndConditionsRequest, $id)
    {
        try {
            DB::beginTransaction();
            $hotel = Hotel::find($id);
            $hotel->propertyTypeId = $request->input('propertyTypeId');
            $hotel->hotelName = $request->input('hotelName');
            // $hotel->contactPerson = $request->input('contactPerson');
            $hotel->contactNumber = $request->input('contactNumber');
            $hotel->email = $request->input('email');
            $hotel->address = $request->input('address');
            $hotel->city = $request->input('city');
            $hotel->country = $request->input('country');
            $hotel->status = $request->input('status');
            $hotel->starRating = $request->input('starRating');
            $hotel->contractExpiration = $request->input('contractExpiration');
            $hotel->contract = $request->input('contract');
            $hotel->minimumRate = $request->input('minimumRate');
            $hotel->description = $request->input('description');
            $hotel->latitude = $request->input('latitude');
            $hotel->longitude = $request->input('longitude');
            $hotel->checkIn = $request->input('checkIn');
            $hotel->checkOut = $request->input('checkOut');
            $hotel->save();

            if ($request->input('newImageUpload')) {
                for ($i = 0; $i < count($request->input('imagePath')); $i++) {
                    $hotelImage = new HotelImage([
                        'hotelId' => $id,
                        'imagePath' => $request->input('imagePath')[$i],
                        'isPrimary' => 0,
                    ]);

                    $hotelImage->save();
                }
            }

            $hotelImages = HotelImage::where('hotelId', $id)->get();
            $ctr = 0;
            foreach ($hotelImages as $image) {
                if ($request->input('toDelete')[$ctr] == 1) {
                    $this->deleteImage($image->id);
                } else {
                    $isPrimary = $request->input('primaryImageIndex') == $ctr ? 1 : 0;
                    $image->isPrimary = $isPrimary;
                    $image->save();
                }
                $ctr++;
            }

            HotelFacility::where('hotelId', $id)->delete();
            if (! empty($request->input('hotelFacility'))) {
                for ($j = 0; $j < count($request->input('hotelFacility')); $j++) {
                    $hotelFacility = new HotelFacility([
                        'hotelId' => $hotel->id,
                        'facilityId' => $request->input('hotelFacility')[$j],
                    ]);

                    $hotelFacility->save();
                }
            }

            if (! empty($request->input('isHighlight'))) {
                for ($k = 0; $k < count($request->input('isHighlight')); $k++) {
                    $highlight = HotelFacility::where('facilityId', $request->input('isHighlight')[$k])->where('hotelId', $hotel->id)->first();
                    $highlight->isHighlight = 1;
                    $highlight->save();
                }
            }

            $hotelContactPerson = $hotelServices->updateContactPerson($hotelContactPersonRequest, $hotel->id);
            $cancellationPolicy = $hotelServices->saveCancellationPolicy($cancellationPolicyRequest, $hotel->id);
            $termsAndConditions = $hotelServices->saveTermsAndConditions($termsAndConditionsRequest, $hotel->id);

            if ($hotelContactPerson != 'OK') {
                return $hotelContactPerson;
            }

            if ($cancellationPolicy != 'OK') {
                return $cancellationPolicy;
            }

            if ($termsAndConditions != 'OK') {
                return $termsAndConditions;
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Hotel',
                'description' => 'Updated '.$request->input('hotelName').' in Hotels',
            ]);

            DB::commit();

            return response()->json(['message' => 'Hotel Updated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateHotel($id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->status = 0;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Deactivate Hotel',
                'description' => 'Deactivated '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'Hotel Deactivated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateHotel($id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->status = 1;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Activate Hotel',
                'description' => 'Activated '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'Hotel Activated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteHotel($id)
    {
        try {
            $userRole = UserRole::where('hotelId', $id)->get(['id']);
            $voucherCategory = VoucherCategory::where('hotelId', $id)->get(['id']);
            $voucher = Voucher::where('hotelId', $id)->get(['id']);
            $voucherHighlight = VoucherHighlight::whereIn('voucherId', $voucher)->get(['id']);
            $voucherImage = VoucherImage::whereIn('voucherId', $voucher)->get(['id']);

            UserRole::destroy($userRole);
            VoucherImage::destroy($voucherImage);
            VoucherHighlight::destroy($voucherHighlight);
            Voucher::destroy($voucher);
            VoucherCategory::destroy($voucherCategory);

            $hotel = Hotel::find($id);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Hotel',
                'description' => 'Deleted '.$hotel->hotelName.' in Hotels',
            ]);

            $hotel->delete();

            return response()->json(['message' => 'Hotel Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelName()
    {
        try {
            $hotelName = Hotel::where('id', Auth::user()->userRole[0]->hotelId)->first()->hotelName;

            return response()->json(['message' => 'success', 'hotelName' => $hotelName], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function uploadContract(Request $request, $id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->status = 1;
            $hotel->contract = $request->input('contract');
            $hotel->contractExpiration = $request->input('contractExpiration');
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Hotel Contract Uploaded',
                'description' => $hotel->hotelName.' Contract Uploaded in Hotels',
            ]);

            return response()->json(['message' => 'Hotel Contract Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function featureHotels(Request $request)
    {
        try {

            for ($x = 0; $x < count($request->input('id')); $x++) {
                $count = Hotel::where('isFeatured', 1)->get()->count();
                $hotel = Hotel::find($request->input('id')[$x]);
                if ($count < 5) {
                    $hotel->isFeatured = 1;
                    $hotel->save();

                    ActionHistory::create([
                        'userId' => auth()->id(),
                        'action' => 'Feature Hotel',
                        'description' => 'Featured '.$hotel->hotelName.' in Hotels',
                    ]);
                } else {

                    return response()->json(['message' => 'Error', 'errors' => ['featuredHotel' => ['You have reached the maximum number of featured hotels. The '.$hotel->hotelName.' was not added to featured hotels.']]], 200);
                }
            }

            return response()->json(['message' => 'Hotels Featured!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function addFeature($id)
    {
        try {
            $hotel = Hotel::find($id);

            $hotel->isFeatured = 1;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Feature Hotel',
                'description' => 'Featured '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'The '.$hotel->hotelName.' has been added to Featured Hotels!'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function removeFeature($id)
    {
        try {
            $hotel = Hotel::find($id);
            $hotel->isFeatured = 0;
            $hotel->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Remove Feature Hotel',
                'description' => 'Remove  sFeatured '.$hotel->hotelName.' in Hotels',
            ]);

            return response()->json(['message' => 'The '.$hotel->hotelName.' has been removed from Featured Hotels!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteImage($id)
    {
        try {
            $hotelImage = HotelImage::find($id);
            Storage::delete($hotelImage->imagePath);
            $hotelImage->delete();

            return response()->json(['message' => 'Hotel Image Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $hotelId = Crypt::decryptString($id);
            $this->hotelQueryService->deleteHotelById($hotelId);

            DB::commit();

            return response()->json([
                'message' => 'Hotel has been deleted!',
            ], 200, [], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500, [], JSON_PRETTY_PRINT);
        }
    }

    public function bulkDelete($ids)
    {
        try {
            DB::beginTransaction();

            $ids = explode(',', $ids);

            foreach ($ids as $id) {
                $this->hotelQueryService->deleteHotelById($id);
            }

            DB::commit();

            return response()->json([
                'success' => 'Selected Hotels Deleted!',
            ], 200, [], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500, [], JSON_PRETTY_PRINT);
        }
    }

    public function setFeature($id)
    {
        try {
            DB::beginTransaction();

            $hotel = Hotel::find(Crypt::decryptString($id));

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Feature Hotel',
                'description' => $hotel->isFeatured ? 'Remove' : 'Set' . " {$hotel->hotelName} as featured hotel",
            ]);

            $hotel->isFeatured = $hotel->isFeatured === 1 ? 0 : 1;
            $hotel->save();

            DB::commit();

            return response()->json([
                'message' => $hotel->isFeatured ? 'Hotel has been set as featured!' : 'Hotel has been removed from featured hotels!',
            ], 200,[], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500, [], JSON_PRETTY_PRINT);
        }
    }

    public function setStatus($id)
    {
        try {
            DB::beginTransaction();

            $hotel = Hotel::find(Crypt::decryptString($id));
            $hotel->status = $hotel->status === 1 ? 0 : 1;
            $hotel->save();

            $action = $hotel->status ? 'Activate' : 'Deactivate';
            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => "{$action} Hotel",
                'description' => "{$action}d " . $hotel->hotelName . ' in Hotels',
            ]);            

            DB::commit();

            return response()->json([
                'message' => "Hotel {$action}d!",
            ], 200,[], JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500, [], JSON_PRETTY_PRINT);
        }
    }
}
