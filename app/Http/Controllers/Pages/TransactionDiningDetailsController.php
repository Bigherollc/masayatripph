<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class TransactionDiningDetailsController extends Controller
{
    public function index() {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/transactionDiningDetails',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionDiningDetails = json_decode($response->getBody()->getContents(),true);

            return view('dining.transactionDetail.index', [
                'pageType' => 'withHeader', 
                'transactionDiningDetails' => $transactionDiningDetails['transactionDiningDetails'],
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create() {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/user/list/3',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);

            return view('dining.transactionDetail.create', [
                'pageType' => 'withHeader',
                'users' => $users,
                'dinings' => $dinings['dinings'],
                'transactionStatuses' => $transactionStatuses,
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/transaction/number', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionNo = $response->getBody()->getContents();

            $response = $client->request('GET', env('API_URL') . '/transactionDiningDetails/voucherNo',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'diningId' => $request->post('diningId'),
                ]
            ]);
            $voucherNo = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('POST', env('API_URL') . '/transactionDiningDetails/store',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherNo' => str_replace('"','',$voucherNo),
                    'transactionNumber' => str_replace('"','',$transactionNo),
                    'userId' => $request->post('userId'),
                    'paymentReferenceNo' => $request->post('paymentReferenceNo'),
                    'transactionStatusId' => $request->post('transactionStatusId'),
                    'consumedAt' => $request->post('consumedAt'),
                    'roomId' => $request->post('roomId'),
                    'quantity' => $request->post('quantity'),
                    'diningId' => $request->post('diningId'),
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

    public function edit($id) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/transactionDiningDetails/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionDiningDetail = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/user/list/3',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);

            return view('dining.transactionDetail.edit', [
                'pageType' => 'withHeader',
                'transactionDiningDetail' => $transactionDiningDetail['transactionDiningDetail'],
                'users' => $users,
                'dinings' => $dinings['dinings'],
                'transactionStatuses' => $transactionStatuses,
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request, $id) {
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', env('API_URL') . '/transaction/number', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionNo = $response->getBody()->getContents();

            $response = $client->request('GET', env('API_URL') . '/transactionDiningDetails/voucherNo',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'diningId' => $request->post('diningId'),
                ]
            ]);
            $voucherNo = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('PUT', env('API_URL') . '/transactionDiningDetails/update/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'voucherNo' => str_replace('"','',$voucherNo),
                    'transactionNumber' => str_replace('"','',$transactionNo),
                    'userId' => $request->post('userId'),
                    'paymentReferenceNo' => $request->post('paymentReferenceNo'),
                    'transactionStatusId' => $request->post('transactionStatusId'),
                    'consumedAt' => $request->post('consumedAt'),
                    'roomId' => $request->post('roomId'),
                    'quantity' => $request->post('quantity'),
                    'diningId' => $request->post('diningId'),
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
}
