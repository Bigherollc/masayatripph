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

            $response = $client->request('GET', config('app.url').'/api/transportation/transaction',[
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

            $response = $client->request('GET', config('app.url').'/api/transportation',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transportations = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', config('app.url').'/api/user/list/3',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', config('app.url').'/api/transactionStatus',[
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

            $response = $client->request('GET', config('app.url').'/api/transaction/number', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionNo = $response->getBody()->getContents();

            $response = $client->request('POST', config('app.url').'/api/transportation/transaction', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'transactionNumber' => str_replace('"', '', $transactionNo),
                    'userId' => $request->input('userId'),
                    'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                    'transactionStatusId' => $request->input('transactionStatusId'),
                    'consumedAt' => $request->input('consumedAt'),
                    'count' => $request->input('count'),
                    'category' => $request->input('category'),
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
