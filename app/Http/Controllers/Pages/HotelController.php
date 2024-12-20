<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Http;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = $request->get('propertyTypeId') != null ? Crypt::decryptString($request->get('propertyTypeId')) :  null;
            $response = $client->request('GET', env('API_URL') . '/hotel/byProperty/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotels = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/propertyType',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $propertyTypes = json_decode($response->getBody()->getContents(),true);
            
            return view('hotel.index', [
                'pageType' => 'withHeader', 
                'hotels' => $hotels,
                'propertyTypes' => $propertyTypes

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create()
    {

        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/facilityCategory',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $categories = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/facility',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $facilities = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/propertyType',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $propertyTypes = json_decode($response->getBody()->getContents(),true);
            
            $response = $client->request('GET', env('API_URL') . '/userType/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $userTypes = json_decode($response->getBody()->getContents(), true);
        
            return view('hotel.create.index', [
                'pageType' => 'withHeader', 
                'countries' => $countries,
                'facilities' => $facilities,
                'propertyTypes' => $propertyTypes,
                'categories' => $categories['categories'],
                'userTypes' => $userTypes['userTypes']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($request->hasFile('contract'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'contract.*' => 'max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }

                // $contract = $request->file('contract')->store('hotel_contracts', 'public');
                $contract = Storage::disk('s3')->put('hotel_contracts', $request->file('contract'));
            }
            else
            {
                $response = ['errors' => array('Contract is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }

            // Hotel Images
            if($request->hasFile('image'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => $validator->messages(), 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image)
                {
                    // $imagePath[$ctr] = $image->store('hotel_images', 'public');
                    $imagePath[$ctr] = Storage::disk('s3')->put('hotel_images', $image); 
                    $ctr++;
                }
            }
            else
            {
                $response = ['errors' => array('Hotel Image is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }

            $x = 0;
            $contactPeople = [];
            while($x < $request->post('noOfContacts')) 
            {
                if(!empty($request->post('email'. $x)) && !empty($request->post('contactNumber'. $x)) && !empty($request->post('firstName'. $x)))
                {
                    $contactPerson = [
                        'firstName' => $request->post('firstName'. $x),
                        'lastName' => $request->post('lastName'. $x),
                        'email'=> $request->post('email'. $x),
                        'contactNumber'=> $request->post('contactNumber'. $x),
                        'designation'=> $request->post('designation'. $x),
                        'userTypeId'=> $request->post('userType'. $x),
                    ];

                    array_push($contactPeople, $contactPerson);
                    $x++;
                }
                else
                {
                    $x++;
                }
            }

            $response = $client->request('POST', env('API_URL') . '/hotel/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'propertyTypeId' => $request->post('propertyTypeId'),
                    'hotelName' => $request->post('hotelName'),
                    'contactNumber' => trim($request->post('hotelContactNumber')),
                    'email' => $request->post('hotelEmail'),
                    'address' => $request->post('address'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'starRating' => $request->post('starRating'),
                    'contractExpiration' => $request->post('contractExpiration'),
                    'contract' => $contract,
                    'minimumRate' => $request->post('minimumRate'),
                    'description' => $request->post('description'),
                    'imagePath' => $imagePath,
                    'primaryImageIndex' => $request->post('primaryImage'),
                    'hotelFacility' => $request->post('hotelFacility'),
                    'isHighlight' => $request->post('isHighlight'),
                    'latitude' => $request->post('latitude'),
                    'longitude' =>  $request->post('longitude'),
                    'checkIn' => $request->post('checkIn'),
                    'checkOut' =>  $request->post('checkOut'),
                    'contactPeople'=> $contactPeople,
                    'termsAndConditions' => $request->post('termsandconditions-trixFields')['content'],
                    'daysToCancel' => $request->post('daysToCancel'),
                    'isWithCancellationFee' => $request->post('isWithCancellationFee'),
                    'cancellationFee' => $request->post('cancellationFee'),
                    'isRefundable' => $request->post('isRefundable'),
                    'refund' => $request->post('refund'),
                    'policy' => $request->post('cancellationpolicy-trixFields')['content']
                ]
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            // if($hotel['message'] == 'Hotel Created!')
            // {

            //     $response = $client->request('POST', env('API_URL') . '/contactPerson/store',[
            //         'headers' => [
            //             'Accept' => 'application/json',
            //             'Authorization' => 'Bearer ' . $token,
            //         ], 
            //         'json' => [
            //             'hotelId' => $hotel['id'],
            //             'contactPeople'=> $contactPeople
            //         ]
            //     ]);           
            //     $contacts = json_decode($response->getBody()->getContents(),true);

            //     $response = $client->request('POST', env('API_URL') . '/termsAndConditions/store',[
            //         'headers' => [
            //             'Accept' => 'application/json',
            //             'Authorization' => 'Bearer ' . $token,
            //         ], 
            //         'json' => [
            //             'hotelId' => $hotel['id'],
            //             'title' => $request->post('title'),
            //             'termsAndConditions' => $request->post('termsandconditions-trixFields')['content']
            //         ]
            //     ]);           
            //     $termsAndConditions = json_decode($response->getBody()->getContents(),true);

            //     $response = $client->request('POST', env('API_URL') . '/cancellationPolicy/store',[
            //         'headers' => [
            //             'Accept' => 'application/json',
            //             'Authorization' => 'Bearer ' . $token,
            //         ], 
            //         'json' => [
            //             'hotelId' => $hotel['id'],
            //             'daysToCancel' => $request->post('daysToCancel'),
            //             'isWithCancellationFee' => $request->post('isWithCancellationFee'),
            //             'cancellationFee' => $request->post('cancellationFee'),
            //             'isRefundable' => $request->post('isRefundable'),
            //             'refund' => $request->post('refund'),
            //             'policy' => $request->post('cancellationpolicy-trixFields')['content']
            //         ]
            //     ]);           
            //     $cancellationPolicy = json_decode($response->getBody()->getContents(),true);
            // }

            // return $hotel;


            if($hotel['message'] == 'Error')
            {
                return redirect()->back()->withInput()->withErrors($hotel['errors'])->with([
                    'response' => $hotel,
                    'pageType' => 'withHeader',
                ]);
            }
            else
            {
                return redirect()->back()->withInput()->with([
                    'response' => $hotel,
                    'pageType' => 'withHeader',
                ]);
            }
           

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }   

    public function show($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/hotel/' .$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/facility',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $facilities = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/facilityCategory',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $categories = json_decode($response->getBody()->getContents(),true);

            $ctr = 0;
            foreach($facilities['facilities'] as $facility)
            {
                for($x=0; $x<count($hotel['hotel']['hotel_facility']); $x++)
                {
                    if($facility['id'] == $hotel['hotel']['hotel_facility'][$x]['facilityId'])
                    {
                        $facilities['facilities'][$ctr]['isChecked'] = 1;
                        if($hotel['hotel']['hotel_facility'][$x]['isHighlight'] == 1)
                        {
                            $facilities['facilities'][$ctr]['isHighlight'] = 1;
                        }
                        break;
                    }
                }

                $ctr++;
            }

            $response = $client->request('GET', env('API_URL') . '/propertyType',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $propertyTypes = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/userType/hotel',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);        
            $userTypes = json_decode($response->getBody()->getContents(), true);

            return view('hotel.edit.index', [
                'pageType' => 'withHeader',
                'hotel' => $hotel['hotel'],
                'countries' => $countries,
                'facilities' => $facilities,
                'propertyTypes' => $propertyTypes,
                'categories' => $categories['categories'],
                'userTypes' => $userTypes['userTypes']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request, $id)
    {
        // return $request->all();
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($request->hasFile('contract'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'contract.*' => 'max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $contract = Storage::disk('s3')->put('hotel_contracts', $request->file('contract'));
            }
            else
            {      
                $contract = $request->post('oldContract');
            }

            $imagePath = $request->post('imagePath');
            $newImageUpload = false; // not updated or no new image have been uploaded
            if($request->hasFile('image'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }

                $images = $request->file('image');
                $imagePath = [];
                $ctr = 0;
                foreach($images as $image)
                {
                    $imagePath[$ctr] = Storage::disk('s3')->put('hotel_images', $image);
                    $ctr++;
                }

                $newImageUpload = true;
            }

            $x = 0; 
            $contactPeople = [];
            while($x < $request->post('noOfContacts')) 
            {
                if(!empty($request->post('email'. $x)) && !empty($request->post('contactNumber'. $x)) && !empty($request->post('firstName'. $x)))
                {
                    $contactPerson = [
                        'id' => $request->post('contactPersonId'. $x),
                        'firstName' => $request->post('firstName'. $x),
                        'lastName' => $request->post('lastName'. $x),
                        'email'=> $request->post('email'. $x),
                        'contactNumber'=> $request->post('contactNumber'. $x),
                        'designation'=> $request->post('designation'. $x),
                        'userTypeId'=> $request->post('userType'. $x),
                    ];

                    array_push($contactPeople, $contactPerson);
                    $x++;
                }
                else
                {
                    $x++;
                }
            }
            
            $status = $request->post('status') == 'on' ? 1 : 0;
            $response = $client->request('PUT', env('API_URL') . '/hotel/update/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ], 
                'json' => [
                    'propertyTypeId' => $request->post('propertyTypeId'),
                    'hotelName' => $request->post('hotelName'),
                    'contactNumber' => $request->post('hotelContactNumber'),
                    'email' => $request->post('hotelEmail'),
                    'address' => $request->post('address'),
                    'city' => $request->post('city'),
                    'country' => $request->post('country'),
                    'status' => $status,
                    'starRating' => $request->post('starRating'),
                    'contractExpiration' => $request->post('contractExpiration'),
                    'contract' => $contract,
                    'minimumRate' => $request->post('minimumRate'),
                    'description' => $request->post('description'),
                    'imagePath' => $imagePath,
                    'newImageUpload' => $newImageUpload,
                    'primaryImageIndex' => $request->post('primaryImage'),
                    'hotelFacility' => $request->post('hotelFacility'),
                    'isHighlight' => $request->post('isHighlight'),
                    'latitude' => $request->post('latitude'),
                    'longitude' =>  $request->post('longitude'),
                    'checkIn' => $request->post('checkIn'),
                    'checkOut' =>  $request->post('checkOut'),
                    'contactPeople'=> $contactPeople,
                    'daysToCancel' => $request->post('daysToCancel'),
                    'isWithCancellationFee' => $request->post('isWithCancellationFee'),
                    'cancellationFee' => $request->post('cancellationFee'),
                    'isRefundable' => $request->post('isRefundable'),
                    'refund' => $request->post('refund'),
                    'policy' => $request->post('cancellationpolicy-trixFields')['content'],
                    'termsAndConditions' => $request->post('termsandconditions-trixFields')['content'],
                    'toDelete' => $request->post('toDelete')


                ]
            ]);

            $hotel = json_decode($response->getBody()->getContents(),true);

            if($hotel['message'] == 'Error')
            {
                return redirect()->back()->withInput()->withErrors($hotel['errors'])->with([
                    'response' => $hotel,
                    'pageType' => 'withHeader',
                ]);
            }
            else
            {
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('DELETE', env('API_URL') . '/hotel/delete/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(),true);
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/hotel/deactivate/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/hotel/activate/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->post('id'));
            foreach($ids as $id)
            {
                $response = $client->request('PUT', env('API_URL') . '/hotel/deactivate/' . $id ,[
                    'headers' => [
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $token,
                    ]
                ]);
            }
            
            $response = json_decode($response->getBody()->getContents(),true);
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Auth::user()->hotelDetails()->hotelId;

            $response = $client->request('GET', env('API_URL') . '/hotel/' .$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $imagePath = '';
            foreach($hotel['hotel']['hotel_image'] as $image)
            {
                if($image['isPrimary'] == 1)
                {
                    $imagePath = $image['imagePath'];
                }
            }

            return view('hotel.myHotel', [
                'pageType' => 'withHeader',
                'hotel' => $hotel['hotel'],
                'imagePath' => $imagePath
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function showHotelDetails()
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Auth::user()->hotelDetails()->hotelId;

            $response = $client->request('GET', env('API_URL') . '/hotel/' .$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/country',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $countries = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/facility',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $facilities = json_decode($response->getBody()->getContents(),true);

            $ctr = 0;
            foreach($facilities['facilities'] as $facility)
            {
                for($x=0; $x<count($hotel['hotel']['hotel_facility']); $x++)
                {
                    if($facility['id'] == $hotel['hotel']['hotel_facility'][$x]['facilityId'])
                    {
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
                'facilities' => $facilities
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }

        
    }

    public function dashboard($id, Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($request->id);
            
            $response = $client->request('GET', env('API_URL') . '/voucher/overview/' .$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherOverview = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/vouchersales/overview/' .$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherSalesOverview = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/vouchersales/hotel/' . $hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $voucherSales = json_decode($response->getBody()->getContents(),true);

            return view('hotel.dashboard', [
                'pageType' => 'withHeader',
                'voucherOverview' => $voucherOverview,
                'voucherSalesOverview' => $voucherSalesOverview,
                'id' => $request->id,
                'voucherSales' => $voucherSales
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function deleteContactPerson(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('DELETE', env('API_URL') . '/contactPerson/delete/' .$request->get('id'),[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(),true);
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
        $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($city) . "&key={$apiKey}");

        $data = $response->json();
        $location = null;

        // Parse the response to get the coordinates
        if (!empty($data['results'])) {
            $geometry = $data['results'][0]['geometry']['location'];
            $location = [
                'lat' => $geometry['lat'],
                'lng' => $geometry['lng']
            ];
        }

        return response()->json($location);
    }

    public function updateContract(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            if($request->hasFile('contract'))
            {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'contract.*' => 'max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }

                $contract = $request->file('contract')->store('hotel_contracts', 'public');
            }
            else
            {
                $response = ['errors' => array('Contract is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('PUT', env('API_URL') . '/hotel/uploadContract/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json'=> [
                    'contract' => $contract,
                    'contractExpiration' => $request->post('contractExpiration')
                ]
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', env('API_URL') . '/hotel/feature',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'id' => $request->post('id')
                ]
            ]);

            $response = json_decode($response->getBody()->getContents(),true);
            return $response;

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function addFeatureHotel($id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/hotel/addFeature/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('PUT', env('API_URL') . '/hotel/removeFeature/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            
            $response = json_decode($response->getBody()->getContents(),true);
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
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/hotel/' .$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            
            $hotel = json_decode($response->getBody()->getContents(),true);
            
            return Storage::download($hotel['hotel']['contract']);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

    public function getHotelContract($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $hotelId = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/hotel/'.$hotelId,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            return view('hotel.contract', [
                'pageType' => 'withHeader', 
                'hotel' => $hotel['hotel'],
                'hotelSubCategory' => true,
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function deleteImage(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('DELETE', env('API_URL') . '/hotel/deleteImage/'.$id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $hotel = json_decode($response->getBody()->getContents(),true);

            Storage::delete($request->post('imagePath'));
            return "OK";

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage());
        }
    }

}
