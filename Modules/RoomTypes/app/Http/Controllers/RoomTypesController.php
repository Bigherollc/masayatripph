<?php

namespace Modules\RoomTypes\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\RoomImage;
use App\Models\RoomType;
use App\Services\StorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Hotels\Services\HotelQueryService;
use Modules\RoomTypes\Services\RoomTypeServices;
use Intervention\Image\Laravel\Facades\Image;
class RoomTypesController extends Controller
{
    protected $hotelQueryService;
    protected $roomTypeServices;

    public function __construct(HotelQueryService $hotelQueryService, RoomTypeServices $roomTypeServices)
    {
        $this->hotelQueryService = $hotelQueryService;
        $this->roomTypeServices = $roomTypeServices;
    }

    public function index($id)
    {
        try {
            $hotelId = Crypt::decryptString($id);
            $roomTypes = $this->roomTypeServices->fetchAllHotelRoomType($hotelId);
            $hotel = $this->hotelQueryService->fetchHotel($hotelId);

            return view('roomtypes::index', array_merge($this->getPermission(), [
                'pageType' => 'withHeader',
                'roomTypes' => $roomTypes,
                'id' => $id,
                'hotel' => $hotel,
                'hotelSubCategory' => true,
                'hotelId' => $hotelId,
            ]));

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create(Request $request, $id)
    {

        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $hotelId = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url').'/api/hotel/'.$hotelId, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/amenity', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $amenities = json_decode($response->getBody()->getContents(), true);

            return view('roomtypes::create', [
                'pageType' => 'withHeader',
                'id' => $hotelId,
                'hotel' => $hotel['hotel'],
                'amenities' => $amenities,
                'hotelSubCategory' => true,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $roomType = new RoomType([
                'hotelId' => $request->input('hotelId'),
                'type' => $request->input('type'),
                'status' => 1,
                'description' => $request->input('description'),
                'bedConfiguration' => $request->input('bedConfiguration'),
                'minimumOccupants' => $request->input('minimumOccupants') ? $request->input('minimumOccupants') : 0,
                'maximumOccupants' => $request->input('maximumOccupants'),
                'adultMax' => $request->input('adultMax'),
                'adultMin' => $request->input('adultMin') ? $request->input('adultMin') : 0,
                'childMax' => $request->input('childMax'),
                'childMin' => $request->input('childMin') ? $request->input('childMin') : 0,
            ]);
            
            $roomType->save();

            $id = $roomType->id;

            if ($request->hasFile('featured_image')) {
                $validator = Validator::make($request->all(), [
                    'featured_image' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $image = $request->file('featured_image');
                if(is_array($request['remove_featured_image'])){
                    foreach ($request['remove_featured_image'] as $imageID) {
                        RoomImage::where('roomTypeId',$id)->find($imageID)->delete();
                    }
                }

                $upload = $image;                    
                $image = Image::read($image); 

                
                $originalWidth = $image->width();
                $originalHeight = $image->height();
                
                $image = $image->resize(
                    intval($originalWidth * 0.5),
                    intval($originalHeight * 0.5)
                );

                $savedPath = StorageService::storeToMultipleDisk(
                    'room_images',
                    $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                );

                RoomImage::create([
                    'roomTypeId' => $id,
                    'imagePath' => $savedPath,
                    'status' => 1,
                    'isPrimary' => 1
                ]);
            }

            if ($request->hasFile('additional_images')) {
                $validator = Validator::make($request->all(), [
                    'additional_images.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('additional_images');
                if(is_array($request['remove_additional_images'])){
                    foreach ($request['remove_additional_images'] as $imageID) {
                        RoomImage::where('roomTypeId',$id)->find($imageID)->delete();
                    }
                }

                foreach ($images as $image) {

                    $upload = $image;                    
                    $image = Image::read($image); 

                    
                    $originalWidth = $image->width();
                    $originalHeight = $image->height();
                    
                    $image = $image->resize(
                        intval($originalWidth * 0.5),
                        intval($originalHeight * 0.5)
                    );

                    $savedPath = StorageService::storeToMultipleDisk(
                        'room_images',
                        $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                    );

                    RoomImage::create([
                        'roomTypeId' => $id,
                        'imagePath' => $savedPath,
                        'status' => 1,
                        'isPrimary' => 0
                    ]);
                }
            }
            

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Room Type Created!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($hotel, $id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::guard('admin')->user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('GET', config('app.url').'/api/roomType/get/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $roomType = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/hotel/'.$roomType['roomType']['hotelId'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            // $response = $client->request('GET', env('API_URL') . '/amenity',[
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);
            // $amenities = json_decode($response->getBody()->getContents(),true);

            // $ctr = 0;
            // foreach($amenities['amenities'] as $amenity)
            // {
            //     for($x=0; $x<count($roomType['roomType']['room_amenity']); $x++)
            //     {
            //         if($amenity['id'] == $roomType['roomType']['room_amenity'][$x]['amenityId'])
            //         {
            //             $amenities['amenities'][$ctr]['isChecked'] = 1;
            //             if($roomType['roomType']['room_amenity'][$x]['isHighlight'] == 1)
            //             {
            //                 $amenities['amenities'][$ctr]['isHighlight'] = 1;
            //             }
            //             break;
            //         }
            //     }

            //     $ctr++;
            // }

            return view('roomtypes::edit', [
                'pageType' => 'withHeader',
                'roomType' => $roomType['roomType'],
                'hotel' => $hotel['hotel'],
                'id' => $id,
                // 'amenities' => $amenities,
                'hotelSubCategory' => true,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {

        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::guard('admin')->user()->createToken('auth_token')->plainTextToken;

            $remove_image = json_decode($request['remove_image'], true);
            if(isset($request['remove_image']) && is_array($remove_image)){
                foreach ($remove_image as $imageID) {
                    RoomImage::where('roomTypeId',$id)->find($imageID)->delete();
                }
            }

            if ($request->hasFile('featured_image')) {
                $validator = Validator::make($request->all(), [
                    'featured_image' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                
                $image = $request->file('featured_image');
                RoomImage::where('roomTypeId',$id)->where('roomTypeId',$id)
                    ->where('isPrimary',1)
                    ->delete();

                $fileName = $image->getClientOriginalName();
                $filePath = 'room_images/' . $fileName;


                $upload = $image;                    
                $image = Image::read($image); 

                
                $originalWidth = $image->width();
                $originalHeight = $image->height();
                
                $image = $image->resize(
                    intval($originalWidth * 0.5),
                    intval($originalHeight * 0.5)
                );

                $savedPath = StorageService::storeToMultipleDisk(
                    $filePath,
                    $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                );

                RoomImage::create([
                   'roomTypeId' => $id,
                   'imagePath' => $savedPath,
                   'status' => 1,
                   'isPrimary' => 1
                ]);
            }

            if ($request->hasFile('additional_images')) {
                $validator = Validator::make($request->all(), [
                    'additional_images.*' => 'mimes:jpeg,jpg,png|max:2048',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];
                    return redirect()->back()->withInput()->with([
                        'response' => $response,
                        'pageType' => 'withHeader',
                    ]);
                }
                $images = $request->file('additional_images');

                foreach ($images as $image) {
                    $fileName = $image->getClientOriginalName();
                    $filePath = 'room_images/' . $fileName;

                    $upload = $image;                    
                    $image = Image::read($image); 

                    
                    $originalWidth = $image->width();
                    $originalHeight = $image->height();
                    
                    $image = $image->resize(
                        intval($originalWidth * 0.5),
                        intval($originalHeight * 0.5)
                    );

                    $savedPath = StorageService::storeToMultipleDisk(
                        $filePath,
                        $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                    );

                    RoomImage::create([
                        'roomTypeId' => $id,
                        'imagePath' => $savedPath,
                        'status' => 1,
                        'isPrimary' => 0
                    ]);
                }
            }

            $status = $request->input('status') == 'on' ? 1 : 0;
            $response = $client->request('PUT', config('app.url').'/api/roomType/update/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'type' => $request->input('type'),
                    'description' => $request->input('description'),
                    'bedConfiguration' => $request->input('bedConfiguration'),
                    'minimumOccupants' => $request->input('minimumOccupants'),
                    'maximumOccupants' => $request->input('maximumOccupants'),
                    'adultMax' => $request->input('adultMax'),
                    'childMax' => $request->input('childMax'),
                    'adultMin' => $request->input('adultMin'),
                    'childMin' => $request->input('childMin'),
                    'status' => $status,
//                    'primaryImageIndex' => $request->input('primaryImage'), // to check only if there is selected primary image
                    // 'roomAmenity' => $request->input('roomAmenity'),
                    // 'isHighlight' => $request->input('isHighlight')
                ],
            ]);

            $response = json_decode($response->getBody()->getContents(), true);
//            if ($response['message'] == 'Room Type Updated!') {
//                $response = $client->request('PUT', config('app.url').'/api/roomType/image/update', [
//                    'headers' => [
//                        'Accept' => 'application/json',
//                        'Authorization' => 'Bearer '.$token,
//                    ],
//                    'json' => [
//                        'roomTypeId' => $id,
//                        'imagePath' => $imagePath,
//                        'newImageUpload' => $newImageUpload,
//                        'primaryImageIndex' => $request->input('primaryImage'),
//                        'toDelete' => $request->input('toDelete'),
//                    ],
//                ]);
//                $response = json_decode($response->getBody()->getContents(), true);
//            }

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('DELETE', config('app.url').'/api/roomType/delete/'.$id, [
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
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', config('app.url').'/api/roomType/activate/'.$id, [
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

    public function deactivate(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', config('app.url').'/api/roomType/deactivate/'.$id, [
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
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local'? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $ids = explode(',', $request->input('id'));
            foreach ($ids as $id) {
                $response = $client->request('PUT', config('app.url').'/api/roomType/deactivate/'.$id, [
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

    private function getPermission(): array
    {
        return [
            'can_view' => Auth::guard('admin')->user()->hasPermissionTo('hotel management list'),
            'can_create' => Auth::guard('admin')->user()->hasPermissionTo('hotel management create'),
            'can_update' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update'),
            'can_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
            'can_update_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update') ||
                Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
        ];
    }
}
