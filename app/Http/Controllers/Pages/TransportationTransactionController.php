<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransportationTransactionController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/transportation/transaction',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactions = json_decode($response->getBody()->getContents(),true);

            return view('transportation.transactionDetail.index', [
                'pageType' => 'withHeader', 
                'transactions' => $transactions['transactions'],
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

            $response = $client->request('GET', env('API_URL') . '/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transportations = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/user/list/3',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);

            return view('transportation.transactionDetail.create', [
                'pageType' => 'withHeader', 
                'users' => $users,
                'transportations' => $transportations['transportations'],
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

            $response = $client->request('POST', env('API_URL') . '/transportation/transaction', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'transactionNumber' => str_replace('"', '', $transactionNo),
                    'userId' => $request->post('userId'),
                    'paymentReferenceNo' => $request->post('paymentReferenceNo'),
                    'transactionStatusId' => $request->post('transactionStatusId'),
                    'consumedAt' => $request->post('consumedAt'),
                    'count' => $request->post('count'),
                    'category' => $request->post('category'),
                ]
            ]);

            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);
        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
}
