<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class VoucherInclusionController extends Controller
{
    public function index()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/voucherInclusion', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return view('voucherInclusions.index', [
                'pageType' => 'withHeader',
                'voucherInclusions' => $response['voucherInclusions'],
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

            $response = $client->request('GET', config('app.url').'/api/voucherCategory', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return view('voucherInclusions.create', [
                'pageType' => 'withHeader',
                'voucherCategories' => $response['voucherCategories'],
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

            $response = $client->request('POST', config('app.url').'/api/voucherInclusion/storeInclusion', [
                'headers' => [
                    'Accept' => 'application',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherCategoryId' => $request->input('voucherCategoryId'),
                    'icon' => $request->input('icon'),
                    'inclusion' => $request->input('inclusion'),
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

    public function storeThroughAjax(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', config('app.url').'/api/voucherInclusion/storeInclusion', [
                'headers' => [
                    'Accept' => 'application',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherCategoryId' => $request->input('voucherCategoryId'),
                    'icon' => $request->input('icon'),
                    'inclusion' => $request->input('inclusion'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return $response;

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

            $response = $client->request('GET', config('app.url').'/api/voucherCategory', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherCategory = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/voucherInclusion/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherInclusion = json_decode($response->getBody()->getContents(), true);

            return view('voucherInclusions.edit', [
                'pageType' => 'withHeader',
                'voucherCategories' => $voucherCategory['voucherCategories'],
                'voucherInclusion' => $voucherInclusion['voucherInclusion'],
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

            $response = $client->request('PUT', config('app.url').'/api/voucherInclusion/update/'.$id, [
                'headers' => [
                    'Accept' => 'application',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherCategoryId' => $request->input('voucherCategoryId'),
                    'icon' => $request->input('icon'),
                    'inclusion' => $request->input('inclusion'),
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
