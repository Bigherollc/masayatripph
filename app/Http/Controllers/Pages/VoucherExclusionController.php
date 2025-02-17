<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class VoucherExclusionController extends Controller
{
    public function index()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/voucherExclusion', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return view('voucherExclusions.index', [
                'pageType' => 'withHeader',
                'voucherExclusions' => $response['voucherExclusions'],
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

            return view('voucherExclusions.create', [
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

            $response = $client->request('POST', config('app.url').'/api/voucherExclusion/store', [
                'headers' => [
                    'Accept' => 'application',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherCategoryId' => $request->input('voucherCategoryId'),
                    'icon' => $request->input('icon'),
                    'exclusion' => $request->input('exclusion'),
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

            $response = $client->request('POST', config('app.url').'/api/voucherExclusion/store', [
                'headers' => [
                    'Accept' => 'application',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherCategoryId' => $request->input('voucherCategoryId'),
                    'icon' => $request->input('icon'),
                    'exclusion' => $request->input('exclusion'),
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

            $response = $client->request('GET', config('app.url').'/api/voucherExclusion/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $voucherExclusion = json_decode($response->getBody()->getContents(), true);

            return view('voucherExclusions.edit', [
                'pageType' => 'withHeader',
                'voucherCategories' => $voucherCategory['voucherCategories'],
                'voucherExclusion' => $voucherExclusion['voucherExclusion'],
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

            $response = $client->request('PUT', config('app.url').'/api/voucherExclusion/update/'.$id, [
                'headers' => [
                    'Accept' => 'application',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherCategoryId' => $request->input('voucherCategoryId'),
                    'icon' => $request->input('icon'),
                    'exclusion' => $request->input('exclusion'),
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
