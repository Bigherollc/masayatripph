<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class VoucherUserReviewController extends Controller
{
    public function index($type, Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $type = ucfirst($type);

            $response = $client->request('GET', config('app.url').'/api/voucher/type/'.$type, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $vouchers = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/voucherUserReview', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherId' => $request->input('voucherId'),
                    'categoryId' => $vouchers['categoryId'],
                ],
            ]);
            $reviews = json_decode($response->getBody()->getContents(), true);

            if ($type == 'Tours') {
                $parentRoute = 'Travel';
            }
            if ($type == 'Dining') {
                $parentRoute = 'Dining';
            }
            if ($type == 'Transportation') {
                $parentRoute = 'Transportation';
            }
            if ($type == 'Visa') {
                $parentRoute = 'Visa';
            }

            return view('voucherUserReviews.index', [
                'pageType' => 'withHeader',
                'type' => $type,
                'parentRoute' => $parentRoute,
                'reviews' => $reviews['reviews'],
                'vouchers' => $vouchers['vouchers'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/voucher', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $vouchers = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/users', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            return view('voucherUserReview.create', [
                'pageType' => 'withHeader',
                'vouchers' => $vouchers['vouchers'],
                'users' => $users['users'],
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('POST', config('app.url').'/api/voucherUserReview', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherId' => $request->input('vouhcerId'),
                    'userId' => $request->input('userId'),
                    'service' => $request->input('service'),
                    'facility' => $request->input('facility'),
                    'valueForMoney' => $request->input('valueForMoney'),
                    'safetyMeasures' => $request->input('safetyMeasures'),
                    'review' => $request->input('review'),
                ],
            ]);
            $response = json_decode($response->getBody()->getContents(), true);

            return redirect()->back()->withInput()->with([
                'response' => $response,
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function edit(Request $request, $id)
    {
        try {

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function delete($id)
    {
        try {

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function approve($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url').'/api/voucherUserReview/approve/'.$id, [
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
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function unapprove($id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url').'/api/voucherUserReview/unapprove/'.$id, [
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
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
