<?php

namespace Modules\Hotels\Http\Controllers\Admin;

use App\Models\Hotel;
use App\Models\HotelPropertyType;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelPropertyTypeController;
use App\Services\StorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Modules\Hotels\Services\HotelQueryService;
use Modules\StorageSetting\Models\StorageSetting;

class HotelsController extends Controller
{
    protected HotelController $hotelController;
    protected HotelPropertyTypeController $hotelPropertyTypeController;
    protected HotelQueryService $hotelQueryService;

    public function __construct(
        HotelController $hotelController,
        HotelPropertyTypeController $hotelPropertyTypeController,
        HotelQueryService $hotelQueryService
    )
    {
        $this->hotelController = $hotelController;
        $this->hotelPropertyTypeController = $hotelPropertyTypeController;
        $this->hotelQueryService = $hotelQueryService;
    }

    public function index(Request $request)
    {
        try {
            // Property types for the filter dropdown
            $propertyTypes = HotelPropertyType::get()->map(function ($item) {
                return [
                    'value' => $item->id,
                    'name' => $item->propertyType,
                ];
            })->toArray();

            $propertyTypes = array_merge([['value' => 'all', 'name' => 'All Property Types']], $propertyTypes);

            // Columns for the table
            $columns = [
                ['field' => 'id', 'title' => 'ID'],
                ['field' => 'hotel_property_type.propertyType', 'title' => 'Property'],
                ['field' => 'hotelName', 'title' => 'Name', 'width' => '30%'],
                ['field' => 'contactNumber', 'title' => 'Contact Number'],
                ['field' => 'city', 'title' => 'City'],
                ['field' => 'isFeatured', 'title' => 'Status', 'type' => 'chips', 'width' => '120px', 'color' => [
                    'success' => 'Featured',
                ]],
            ];

            // Return the view with data
            return view('hotels::admin.hotel', [
                'pageType' => 'withHeader',
                'propertyTypes' => $propertyTypes,
                'columns' => $columns,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        return view('hotel.create.index',[
            'pageType' => 'withHeader',
        ]);

//        try {
//            $client = new \GuzzleHttp\Client;
//            $token = Auth::user()->createToken('auth_token')->plainTextToken;
//
//            $response = $client->request('GET', config('app.url').'/api/country', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $countries = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/facilityCategory', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $categories = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/facility', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $facilities = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/propertyType', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $propertyTypes = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/userType/hotel', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $userTypes = json_decode($response->getBody()->getContents(), true);
//
//            return view('hotel.create.index', [
//                'pageType' => 'withHeader',
//                'countries' => $countries,
//                'facilities' => $facilities,
//                'propertyTypes' => $propertyTypes,
//                'categories' => $categories['categories'],
//                'userTypes' => $userTypes['userTypes'],
//            ]);
//
//        } catch (ClientException $e) {
//            throw new \Exception($e->getMessage());
//        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'propertyTypeId' => ['required', 'integer', 'exists:hotelPropertyTypes,id'],
            'hotelName' => ['required', 'string', 'max:255'],
            'contactNumber' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'starRating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'contractExpiration' => ['nullable', 'date'],
            'contract' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
            'minimumRate' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'imagePath' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'primaryImageIndex' => ['nullable', 'integer'],
            'hotelFacility' => ['nullable', 'array'],
            'isHighlight' => ['nullable', 'boolean'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'checkIn' => ['nullable', 'date_format:H:i'],
            'checkOut' => ['nullable', 'date_format:H:i'],
            'contactPeople' => ['nullable', 'array'],
            'termsAndConditions' => ['nullable', 'string'],
            'daysToCancel' => ['nullable', 'integer', 'min:0'],
            'isWithCancellationFee' => ['nullable', 'boolean'],
            'cancellationFee' => ['nullable', 'numeric', 'min:0'],
            'isRefundable' => ['nullable', 'boolean'],
            'refund' => ['nullable', 'numeric', 'min:0'],
            'policy' => ['nullable', 'string'],
        ]);

        dd($request->validated());
//        try {
//            $client = new \GuzzleHttp\Client;
//            $token = Auth::user()->createToken('auth_token')->plainTextToken;
//
//            if ($request->hasFile('contract')) {
//                // Custom validation for file to upload
//                $validator = Validator::make($request->all(), [
//                    'contract.*' => 'max:2048',
//                ]);
//                if ($validator->fails()) {
//                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];
//
//                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
//                        'response' => $response,
//                        'pageType' => 'withHeader',
//                    ]);
//                }
//
//                // $contract = $request->file('contract')->store('hotel_contracts', 'public');
//                $contract = Storage::disk('s3')->put('hotel_contracts', $request->file('contract'));
//            } else {
//                $response = ['errors' => ['Contract is required.'], 'message' => 'Image Error'];
//
//                return redirect()->back()->withInput()->with([
//                    'response' => $response,
//                    'pageType' => 'withHeader',
//                ]);
//            }
//
//            // Hotel Images
//            if ($request->hasFile('image')) {
//                // Custom validation for file to upload
//                $validator = Validator::make($request->all(), [
//                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
//                ]);
//                if ($validator->fails()) {
//                    $response = ['errors' => $validator->messages(), 'message' => 'Error'];
//
//                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
//                        'response' => $response,
//                        'pageType' => 'withHeader',
//                    ]);
//                }
//                $images = $request->file('image');
//                $imagePath = [];
//                $ctr = 0;
//                foreach ($images as $image) {
//                    // $imagePath[$ctr] = $image->store('hotel_images', 'public');
//                    $imagePath[$ctr] = Storage::disk('s3')->put('hotel_images', $image);
//                    $ctr++;
//                }
//            } else {
//                $response = ['errors' => ['Hotel Image is required.'], 'message' => 'Image Error'];
//
//                return redirect()->back()->withInput()->with([
//                    'response' => $response,
//                    'pageType' => 'withHeader',
//                ]);
//            }
//
//            $x = 0;
//            $contactPeople = [];
//            while ($x < $request->input('noOfContacts')) {
//                if (! empty($request->input('email'.$x)) && ! empty($request->input('contactNumber'.$x)) && ! empty($request->input('firstName'.$x))) {
//                    $contactPerson = [
//                        'firstName' => $request->input('firstName'.$x),
//                        'lastName' => $request->input('lastName'.$x),
//                        'email' => $request->input('email'.$x),
//                        'contactNumber' => $request->input('contactNumber'.$x),
//                        'designation' => $request->input('designation'.$x),
//                        'userTypeId' => $request->input('userType'.$x),
//                    ];
//
//                    array_push($contactPeople, $contactPerson);
//                    $x++;
//                } else {
//                    $x++;
//                }
//            }
//
//            $response = $client->request('POST', config('app.url').'/api/hotel/store', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//                'json' => [
//                    'propertyTypeId' => $request->input('propertyTypeId'),
//                    'hotelName' => $request->input('hotelName'),
//                    'contactNumber' => trim($request->input('hotelContactNumber')),
//                    'email' => $request->input('hotelEmail'),
//                    'address' => $request->input('address'),
//                    'city' => $request->input('city'),
//                    'country' => $request->input('country'),
//                    'starRating' => $request->input('starRating'),
//                    'contractExpiration' => $request->input('contractExpiration'),
//                    'contract' => $contract,
//                    'minimumRate' => $request->input('minimumRate'),
//                    'description' => $request->input('description'),
//                    'imagePath' => $imagePath,
//                    'primaryImageIndex' => $request->input('primaryImage'),
//                    'hotelFacility' => $request->input('hotelFacility'),
//                    'isHighlight' => $request->input('isHighlight'),
//                    'latitude' => $request->input('latitude'),
//                    'longitude' => $request->input('longitude'),
//                    'checkIn' => $request->input('checkIn'),
//                    'checkOut' => $request->input('checkOut'),
//                    'contactPeople' => $contactPeople,
//                    'termsAndConditions' => $request->input('termsandconditions-trixFields')['content'],
//                    'daysToCancel' => $request->input('daysToCancel'),
//                    'isWithCancellationFee' => $request->input('isWithCancellationFee'),
//                    'cancellationFee' => $request->input('cancellationFee'),
//                    'isRefundable' => $request->input('isRefundable'),
//                    'refund' => $request->input('refund'),
//                    'policy' => $request->input('cancellationpolicy-trixFields')['content'],
//                ],
//            ]);
//            $hotel = json_decode($response->getBody()->getContents(), true);
//
//            // if($hotel['message'] == 'Hotel Created!')
//            // {
//
//            //     $response = $client->request('POST', config('app.url').'/api/contactPerson/store',[
//            //         'headers' => [
//            //             'Accept' => 'application/json',
//            //             'Authorization' => 'Bearer ' . $token,
//            //         ],
//            //         'json' => [
//            //             'hotelId' => $hotel['id'],
//            //             'contactPeople'=> $contactPeople
//            //         ]
//            //     ]);
//            //     $contacts = json_decode($response->getBody()->getContents(),true);
//
//            //     $response = $client->request('POST', config('app.url').'/api/termsAndConditions/store',[
//            //         'headers' => [
//            //             'Accept' => 'application/json',
//            //             'Authorization' => 'Bearer ' . $token,
//            //         ],
//            //         'json' => [
//            //             'hotelId' => $hotel['id'],
//            //             'title' => $request->input('title'),
//            //             'termsAndConditions' => $request->input('termsandconditions-trixFields')['content']
//            //         ]
//            //     ]);
//            //     $termsAndConditions = json_decode($response->getBody()->getContents(),true);
//
//            //     $response = $client->request('POST', config('app.url').'/api/cancellationPolicy/store',[
//            //         'headers' => [
//            //             'Accept' => 'application/json',
//            //             'Authorization' => 'Bearer ' . $token,
//            //         ],
//            //         'json' => [
//            //             'hotelId' => $hotel['id'],
//            //             'daysToCancel' => $request->input('daysToCancel'),
//            //             'isWithCancellationFee' => $request->input('isWithCancellationFee'),
//            //             'cancellationFee' => $request->input('cancellationFee'),
//            //             'isRefundable' => $request->input('isRefundable'),
//            //             'refund' => $request->input('refund'),
//            //             'policy' => $request->input('cancellationpolicy-trixFields')['content']
//            //         ]
//            //     ]);
//            //     $cancellationPolicy = json_decode($response->getBody()->getContents(),true);
//            // }
//
//            // return $hotel;
//
//            if ($hotel['message'] == 'Error') {
//                return redirect()->back()->withInput()->withErrors($hotel['errors'])->with([
//                    'response' => $hotel,
//                    'pageType' => 'withHeader',
//                ]);
//            } else {
//                return redirect()->back()->withInput()->with([
//                    'response' => $hotel,
//                    'pageType' => 'withHeader',
//                ]);
//            }
//
//        } catch (ClientException $e) {
//            throw new \Exception($e->getMessage());
//        }
    }

    public function show($id)
    {
        $hotel = Hotel::query()
            ->with([
                'additional_images',
                'featured_image',
                'contactPerson',
                'hotelFacility:id,hotelId,facilityId',
                'termsAndConditions',
                'cancellation',
            ])
            ->find(Crypt::decryptString($id));

       // return $hotel;
        return view('hotel.edit.index',[
            'pageType' => 'withHeader',
            'hotel' => $hotel,
        ]);
//        try {
//            $client = new \GuzzleHttp\Client;
//            $token = Auth::user()->createToken('auth_token')->plainTextToken;
//            $id = Crypt::decryptString($id);
//
//            $response = $client->request('GET', config('app.url').'/api/hotel/'.$id, [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $hotel = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/country', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $countries = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/facility', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $facilities = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/facilityCategory', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $categories = json_decode($response->getBody()->getContents(), true);
//
//            $ctr = 0;
//            foreach ($facilities['facilities'] as $facility) {
//                for ($x = 0; $x < count($hotel['hotel']['hotel_facility']); $x++) {
//                    if ($facility['id'] == $hotel['hotel']['hotel_facility'][$x]['facilityId']) {
//                        $facilities['facilities'][$ctr]['isChecked'] = 1;
//                        if ($hotel['hotel']['hotel_facility'][$x]['isHighlight'] == 1) {
//                            $facilities['facilities'][$ctr]['isHighlight'] = 1;
//                        }
//                        break;
//                    }
//                }
//
//                $ctr++;
//            }
//
//            $response = $client->request('GET', config('app.url').'/api/propertyType', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $propertyTypes = json_decode($response->getBody()->getContents(), true);
//
//            $response = $client->request('GET', config('app.url').'/api/userType/hotel', [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//            ]);
//            $userTypes = json_decode($response->getBody()->getContents(), true);
//
//            return view('hotel.edit.index', [
//                'pageType' => 'withHeader',
//                'hotel' => $hotel['hotel'],
//                'countries' => $countries,
//                'facilities' => $facilities,
//                'propertyTypes' => $propertyTypes,
//                'categories' => $categories['categories'],
//                'userTypes' => $userTypes['userTypes'],
//            ]);
//
//        } catch (ClientException $e) {
//            throw new \Exception($e->getMessage());
//        }
    }

    public function update(Request $request, $id)
    {
        // return $request->all();
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if ($request->hasFile('contract')) {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'contract.*' => 'max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $contract = Storage::disk(StorageSetting::getDefaultDisk())->put('hotel_contracts', $request->file('contract'));
            } else {
                $contract = $request->input('oldContract');
            }

            $imagePath = $request->input('imagePath');
            $newImageUpload = false; // not updated or no new image have been uploaded
            if ($request->hasFile('image')) {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }

                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach ($images as $image) {
                    $imagePath[$ctr] = Storage::disk(StorageSetting::getDefaultDisk())->put('hotel_images', $image);
                    $ctr++;
                }

                $newImageUpload = true;
            }

            $x = 0;
            $contactPeople = [];
            while ($x < $request->input('noOfContacts')) {
                if (! empty($request->input('email'.$x)) && ! empty($request->input('contactNumber'.$x)) && ! empty($request->input('firstName'.$x))) {
                    $contactPerson = [
                        'id' => $request->input('contactPersonId'.$x),
                        'firstName' => $request->input('firstName'.$x),
                        'lastName' => $request->input('lastName'.$x),
                        'email' => $request->input('email'.$x),
                        'contactNumber' => $request->input('contactNumber'.$x),
                        'designation' => $request->input('designation'.$x),
                        'userTypeId' => $request->input('userType'.$x),
                    ];

                    array_push($contactPeople, $contactPerson);
                    $x++;
                } else {
                    $x++;
                }
            }

            $status = $request->input('status') == 'on' ? 1 : 0;
            $response = $client->request('PUT', config('app.url').'/api/hotel/update/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'propertyTypeId' => $request->input('propertyTypeId'),
                    'hotelName' => $request->input('hotelName'),
                    'contactNumber' => $request->input('hotelContactNumber'),
                    'email' => $request->input('hotelEmail'),
                    'address' => $request->input('address'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'status' => $status,
                    'starRating' => $request->input('starRating'),
                    'contractExpiration' => $request->input('contractExpiration'),
                    'contract' => $contract,
                    'minimumRate' => $request->input('minimumRate'),
                    'description' => $request->input('description'),
                    'imagePath' => $imagePath,
                    'newImageUpload' => $newImageUpload,
                    'primaryImageIndex' => $request->input('primaryImage'),
                    'hotelFacility' => $request->input('hotelFacility'),
                    'isHighlight' => $request->input('isHighlight'),
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                    'checkIn' => $request->input('checkIn'),
                    'checkOut' => $request->input('checkOut'),
                    'contactPeople' => $contactPeople,
                    'daysToCancel' => $request->input('daysToCancel'),
                    'isWithCancellationFee' => $request->input('isWithCancellationFee'),
                    'cancellationFee' => $request->input('cancellationFee'),
                    'isRefundable' => $request->input('isRefundable'),
                    'refund' => $request->input('refund'),
                    'policy' => $request->input('cancellationpolicy-trixFields')['content'],
                    'termsAndConditions' => $request->input('termsandconditions-trixFields')['content'],
                    'toDelete' => $request->input('toDelete'),

                ],
            ]);

            $hotel = json_decode($response->getBody()->getContents(), true);

            if ($hotel['message'] == 'Error') {
                return redirect()->back()->withInput()->withErrors($hotel['errors'])->with([
                    'response' => $hotel,
                    'pageType' => 'withHeader',
                ]);
            } else {
                return redirect()->back()->withInput()->with([
                    'response' => $hotel,
                    'pageType' => 'withHeader',
                ]);
            }

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('DELETE', config('app.url').'/api/hotel/delete/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function deactivate($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', config('app.url').'/api/hotel/deactivate/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function activate($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', config('app.url').'/api/hotel/activate/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function deactivateMany(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach ($ids as $id) {
                $response = $client->request('PUT', config('app.url').'/api/hotel/deactivate/'.$id, [
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer '.$token,
                    ],
                ]);
            }

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function hotelDetails()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Auth::user()->hotelDetails()->hotelId;

            $response = $client->request('GET', config('app.url').'/api/hotel/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            $imagePath = '';
            foreach ($hotel['hotel']['hotel_image'] as $image) {
                if ($image['isPrimary'] == 1) {
                    $imagePath = $image['imagePath'];
                }
            }

            return view('hotel.myHotel', [
                'pageType' => 'withHeader',
                'hotel' => $hotel['hotel'],
                'imagePath' => $imagePath,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function showHotelDetails()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Auth::user()->hotelDetails()->hotelId;

            $response = $client->request('GET', config('app.url').'/api/hotel/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/country', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $countries = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/facility', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $facilities = json_decode($response->getBody()->getContents(), true);

            $ctr = 0;
            foreach ($facilities['facilities'] as $facility) {
                for ($x = 0; $x < count($hotel['hotel']['hotel_facility']); $x++) {
                    if ($facility['id'] == $hotel['hotel']['hotel_facility'][$x]['facilityId']) {
                        $facilities['facilities'][$ctr]['isChecked'] = 1;
                        break;
                    }
                }

                $ctr++;
            }

            return view('hotel.edit.index', [
                'pageType' => 'withHeader',
                'hotel' => $hotel['hotel'],
                'countries' => $countries,
                'facilities' => $facilities,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function dashboard($id, Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($request->id);

            $response = $client->request('GET', config('app.url').'/api/voucher/overview/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherOverview = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/vouchersales/overview/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherSalesOverview = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/vouchersales/hotel/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherSales = json_decode($response->getBody()->getContents(), true);

            return view('hotel.dashboard', [
                'pageType' => 'withHeader',
                'voucherOverview' => $voucherOverview,
                'voucherSalesOverview' => $voucherSalesOverview,
                'id' => $request->id,
                'voucherSales' => $voucherSales,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function deleteContactPerson(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('DELETE', config('app.url').'/api/contactPerson/delete/'.$request->get('id'), [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function geocodeCity(Request $request)
    {
        $city = $request->input('city');

        // Your Google Maps Geocoding API Key
        $apiKey = env('GOOGLE_MAPS_API_KEY');
        $response = Http::get('https://maps.googleapis.com/maps/api/geocode/json?address='.urlencode($city)."&key={$apiKey}");

        $data = $response->json();
        $location = null;

        // Parse the response to get the coordinates
        if (! empty($data['results'])) {
            $geometry = $data['results'][0]['geometry']['location'];
            $location = [
                'lat' => $geometry['lat'],
                'lng' => $geometry['lng'],
            ];
        }

        return response()->json($location);
    }

    public function updateContract(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            if ($request->hasFile('contract')) {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'contract.*' => 'max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }

                $contract = $request->file('contract')->store('hotel_contracts', 'public');
            } else {
                $response = ['errors' => ['Contract is required.'], 'message' => 'Image Error'];

                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('PUT', config('app.url').'/api/hotel/uploadContract/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'contract' => $contract,
                    'contractExpiration' => $request->input('contractExpiration'),
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function featureHotels(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', config('app.url').'/api/hotel/feature', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'id' => $request->input('id'),
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return $response;

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function addFeatureHotel($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', config('app.url').'/api/hotel/addFeature/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function removeFeature($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', config('app.url').'/api/hotel/removeFeature/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function downloadContract($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url').'/api/hotel/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);

            $hotel = json_decode($response->getBody()->getContents(), true);

            return StorageService::download($hotel['hotel']['contract']);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getHotelContract($id)
    {
        try {
            $hotelId = Crypt::decryptString($id);
            $hotel = Hotel::with('contactPerson')->with('contactPerson.user.hotelUser', function ($query) use ($hotelId) {
                $query->where('hotelId', $hotelId);
            })
                ->with('propertyType')
                ->with('hotelImage')
                ->with('hotelFacility.facility')
                ->with('cancellation')
                ->with('termsAndConditions')
                ->where('id', $hotelId)
                ->first();                    

            return view('hotel.contract', [
                'pageType' => 'withHeader',
                'hotel' => $hotel,
                'hotelSubCategory' => true,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function deleteImage(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('DELETE', config('app.url').'/api/hotel/deleteImage/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            Storage::delete($request->input('imagePath'));

            return 'OK';

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
