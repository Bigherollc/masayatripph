<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\TravelPackage;
use App\Services\TourPackageService;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\StorageSetting\Models\StorageSetting;

class TravelPackageController extends Controller
{
    public function index($category = null, $subCategory = null,  $touristType = null)
    {
        try {

            $travelPackages = TravelPackage::with('voucher')->with('merchant');

            if ($category) {
                $travelPackages = $travelPackages->where('tourCategory', $category);
            }
            if ($subCategory) {
                $travelPackages = $travelPackages->where('tourSubCategory', $subCategory);
            }
            if ($touristType) {
                $travelPackages = $travelPackages->where('touristCategory', $touristType);
            }

            $travelPackages = $travelPackages->get();

            return view('travelPackage.index', [
                'pageType' => 'withHeader',
                'travelPackages' => $travelPackages,
                'category' => $category,
                'subCategory' => $subCategory,
                'touristType' => $touristType,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create($category, $subCategory, $touristType)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/travelAgency', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $travelAgencies = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/country', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $countries = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/voucherInclusion/tours', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherInclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/voucherExclusion/tours', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherExclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/travelPackage/merchant', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $merchants = json_decode($response->getBody()->getContents(), true);

            return view('travelPackage.create', [
                'pageType' => 'withHeader',
                'travelAgencies' => $travelAgencies,
                'countries' => $countries,
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'merchants' => $merchants['merchants'],
                'category' => $category,
                'subCategory' => $subCategory,
                'touristType' => $touristType,
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request, $category, $subCategory, $touristType)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            if ($request->hasFile('image')) {
                // Custom validation for file to upload
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
                    'primaryImage' => 'required|string',
                ]);
                if ($validator->fails()) {
                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];

                    return redirect()->back()->withInput()->with([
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
                $response = ['errors' => ['Travel Package Image is required.'], 'message' => 'Image Error'];

                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', config('app.url').'/api/travelPackage/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherName' => $request->input('voucherName'),
                    'quantity' => $request->input('quantity'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'validFrom' => $request->input('validFrom'),
                    'validUntil' => $request->input('validUntil'),
                    'noOfPax' => $request->input('noOfPax'),
                    'price' => $request->input('price'),
                    'masayaPoints' => $request->input('masayaPoints'),
                    'voucherId' => $request->input('voucherId'),
                    'merchantId' => $request->input('merchantId'),
                    'touristCategory' => $touristType,
                    'tourCategory' => $category,
                    'tourSubCategory' => $subCategory,
                    'description' => $request->input('voucher-trixFields')['description'],
                    'itinerary' => $request->input('voucher-trixFields')['itinerary'],
                    'accommodation' => $request->input('voucher-trixFields')['accommodation'],
                    'transportation' => $request->input('voucher-trixFields')['transportation'],
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                    'inclusions' => $request->input('inclusions'),
                    'exclusions' => $request->input('exclusions'),
                    'imagePath' => $imagePath,
                    'primaryImageIndex' => $request->input('primaryImage'),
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

    public function show($category, $subCategory, $touristType, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url').'/api/travelPackage/get/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $travelPackage = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/country', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $countries = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/voucherInclusion/tours', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherInclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/voucherExclusion/tours', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherExclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/travelPackage/merchant', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $merchants = json_decode($response->getBody()->getContents(), true);

            return view('travelPackage.edit', [
                'pageType' => 'withHeader',
                'travelPackage' => $travelPackage['travelPackage'],
                'countries' => $countries,
                'category' => $category,
                'subCategory' => $subCategory,
                'touristType' => $touristType,
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'merchants' => $merchants['merchants'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $category, $subCategory, $touristType, $id)
    {
        try {
//            $client = new \GuzzleHttp\Client;
//            $token = Auth::user()->createToken('auth_token')->plainTextToken;
//            $id = Crypt::decryptString($id);
//
//            $imagePath = [];
//            if ($request->hasFile('image')) {
//                // Custom validation for file to upload
//                $validator = Validator::make($request->all(), [
//                    'image.*' => 'mimes:jpeg,jpg,png|max:2048',
//                ]);
//                if ($validator->fails()) {
//                    $response = ['errors' => [$validator->messages()->all()], 'message' => 'Error'];
//
//                    return redirect()->back()->withInput()->with([
//                        'response' => $response,
//                        'pageType' => 'withHeader',
//                    ]);
//                }
//
//                $images = $request->file('image');
//                $ctr = 0;
//                foreach ($images as $image) {
//                    // $imagePath[$ctr] = $image->store('travel_package_images', 'public');
//                    $imagePath[$ctr] = Storage::disk('s3')->put('voucher_images', $image);
//                    $ctr++;
//                }
//            }
//
//            $status = $request->input('status') == 'on' ? 1 : 0;
//            $response = $client->request('PUT', config('app.url').'/api/travelPackage/update/'.$id, [
//                'headers' => [
//                    'Accept' => 'application/json',
//                    'Authorization' => 'Bearer '.$token,
//                ],
//                'json' => [
//                    'voucherName' => $request->input('voucherName'),
//                    'quantity' => $request->input('quantity'),
//                    'city' => $request->input('city'),
//                    'country' => $request->input('country'),
//                    'validFrom' => $request->input('validFrom'),
//                    'validUntil' => $request->input('validUntil'),
//                    'noOfPax' => $request->input('noOfPax'),
//                    'price' => $request->input('price'),
//                    'masayaPoints' => $request->input('masayaPoints'),
//                    'voucherId' => $request->input('voucherId'),
//                    'merchantId' => $request->input('merchantId'),
//                    'touristCategory' => $touristType,
//                    'tourCategory' => $category,
//                    'tourSubCategory' => $subCategory,
//                    'description' => $request->input('voucher-trixFields')['description'],
//                    'itinerary' => $request->input('voucher-trixFields')['itinerary'],
//                    'accommodation' => $request->input('voucher-trixFields')['accommodation'],
//                    'transportation' => $request->input('voucher-trixFields')['transportation'],
//                    'latitude' => $request->input('latitude'),
//                    'longitude' => $request->input('longitude'),
//                    'inclusions' => $request->input('inclusions'),
//                    'exclusions' => $request->input('exclusions'),
//                    'imagePath' => $imagePath,
//                    'toDelete' => $request->input('toDelete'),
//                    'primaryImageIndex' => $request->input('primaryImage'),
//                ],
//            ]);
//            $response = json_decode($response->getBody()->getContents(), true);
            $id = Crypt::decryptString($id);
            $response = (new TourPackageService())->update($request, $category, $subCategory, $touristType, $id);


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
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('DELETE', config('app.url').'/api/travelPackage/delete/'.$id, [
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

    public function activate($id, Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $response = $client->request('PUT', config('app.url').'/api/travelPackage/activate/'.$id, [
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

    public function deactivate($id, Request $request)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($request->id);

            $response = $client->request('PUT', config('app.url').'/api/travelPackage/deactivate/'.$id, [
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

    public function upcomingTravelPackage()
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/travelPackage/transaction/sales/upcoming', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return view('travelPackage.sales.upcoming', [
                'pageType' => 'withHeader',
                'vouchers' => $response['vouchers'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function completedTravelPackage()
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/travelPackage/transaction/sales/completed', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return view('travelPackage.sales.completed', [
                'pageType' => 'withHeader',
                'vouchers' => $response['vouchers'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function cancelledTravelPackage()
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/travelPackage/transaction/sales/cancelled', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return view('travelPackage.sales.cancelled', [
                'pageType' => 'withHeader',
                'vouchers' => $response['vouchers'],
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function markAsComplete($id)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('POST', config('app.url').'/api/travelPackage/transaction/sales/markAsComplete/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            $masayaPoints = $client->request('POST', config('app.url').'/api/travelPackage/transaction/sales/computeMasayaPoints/'.$response['transactionId'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $masayaPoints = json_decode($masayaPoints->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function cancelTravelPackage($id)
    {
        try {

            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('POST', config('app.url').'/api/travelPackage/transaction/sales/cancel/'.$id, [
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
}
