<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Dining\Models\Restaurant;
use Modules\StorageSetting\Models\StorageSetting;

class DiningController extends Controller
{
    public function index()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url') . '/api/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            return view('dining.index', [
                'pageType' => 'withHeader',
                'diningsActive' => $dinings['diningsActive'],
                'diningsUnactive' => $dinings['diningsUnactive'],
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url') . '/api/dining/merchants', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $merchants = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/voucherInclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherInclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/voucherExclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherExclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/country', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $countries = json_decode($response->getBody()->getContents(), true);

            return view('dining.create', [
                'pageType' => 'withHeader',
                'merchants' => $merchants['merchants'],
                'countries' => $countries,
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId'],
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if ($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,png,jpg|max:2048',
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
                $response = ['errors' => ['Voucher Image is required.'], 'message' => 'Image Error'];

                return redirect()->back()->withInput()->with([
                    'response' => $response,
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', config('app.url') . '/api/dining/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherName' => $request->input('voucherName'),
                    'quantity' => $request->input('quantity'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'validFrom' => $request->input('validFrom'),
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                    'inclusions' => $request->input('inclusions'),
                    'exclusions' => $request->input('exclusions'),
                    'validUntil' => $request->input('validUntil'),
                    'noOfPax' => $request->input('noOfPax'),
                    'price' => $request->input('price'),
                    'masayaPoints' => $request->input('masayaPoints'),
                    'merchantId' => $request->input('merchantId'),
                    'description' => $request->input('voucher-trixFields')['description'],
                    'imagePath' => $imagePath,
                    'toDelete' => $request->input('toDelete'),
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

    public function edit($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url') . '/api/dining/merchants', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $merchants = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/voucherInclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherInclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/voucherExclusion/dinings', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $voucherExclusions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/country', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $countries = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/dining/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $dining = json_decode($response->getBody()->getContents(), true);

            return view('dining.edit', [
                'pageType' => 'withHeader',
                'merchants' => $merchants['merchants'],
                'countries' => $countries,
                'dining' => $dining['dining'],
                'voucherInclusions' => $voucherInclusions['voucherInclusions'],
                'voucherExclusions' => $voucherExclusions['voucherExclusions'],
                'voucherCategoryId' => $voucherInclusions['voucherCategoryId'],
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $imagePath = [];

            if ($request->hasFile('image')) {
                $validator = Validator::make($request->all(), [
                    'image.*' => 'mimes:jpeg,png,jpg|max:2048',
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
            }

            // dd($request->input), $imagePath, $id);
            $response = $client->request('PUT', config('app.url') . '/api/dining/update/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherName' => $request->input('voucherName'),
                    'quantity' => $request->input('quantity'),
                    'city' => $request->input('city'),
                    'country' => $request->input('country'),
                    'validFrom' => $request->input('validFrom'),
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                    'inclusions' => $request->input('inclusions'),
                    'exclusions' => $request->input('exclusions'),
                    'validUntil' => $request->input('validUntil'),
                    'noOfPax' => $request->input('noOfPax'),
                    'price' => $request->input('price'),
                    'masayaPoints' => $request->input('masayaPoints'),
                    'merchantId' => $request->input('merchantId'),
                    'description' => $request->input('voucher-trixFields')['description'],
                    'imagePath' => $imagePath,
                    'toDelete' => $request->input('toDelete'),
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


    public function getAllFeaturedDining(Request $request)
    {
        try {
            $today = date('Y-m-d');

            $restaurants = Restaurant::with(['featuredImage', 'vouchers', 'country','schedules'])->where('isFeatured', 1)->get();

            if ($request->wantsJson()) {
                return response()->json(['message' => 'success', 'dining' => $restaurants], 200);
            }
            return $restaurants;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
