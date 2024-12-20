<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\TransactionStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class TravelPackageTransactionController extends Controller
{
    public function index(Request $request){
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            
            
            if(empty($request->post("dates")))
            {
                $startDate = date("m/d/Y", strtotime("monday this week"));
                $endDate = date("m/d/Y", strtotime("sunday this week"));
            }
            else
            {
                $filter = explode(" - ", $request->post("dates"));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }
            
            $dateRange = $startDate." - ".$endDate;

            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/all',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactions = json_decode($response->getBody()->getContents(),true);

            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);
            
            return view('transaction.travelPackage.index', [
                'pageType' => 'withHeader', 
                'transactions' => $transactions,
                'dateRange' => $dateRange,
                'transactionStatuses' => $transactionStatuses
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show($id){
        try {
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            $response = $client->request('GET', env('API_URL') . '/travelPackage/transaction/'. $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transaction = json_decode($response->getBody()->getContents(),true);

            
            $response = $client->request('GET', env('API_URL') . '/transactionStatus',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $transactionStatuses = json_decode($response->getBody()->getContents(),true);

            $currencies = [
                'PHP', // Philippine Peso
                'USD', // US Dollar
                'CNY', // Chinese Yuan (RMB)
                'JPY', // Japanese Yen
                'IDR', // Indonesian Rupiah
                'KRW', // South Korean Won
            ];

            $response = $client->request('GET', env('API_URL') . '/customer/profile/' .$transaction['transaction']['userId'] ,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ]
            ]);   
                   
            $profile = json_decode($response->getBody()->getContents(),true);
            
            return view('transaction.travelPackage.edit', [
                'pageType' => 'withHeader', 
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'currencies' => $currencies,
                'transactionStatuses' => $transactionStatuses,
                'userPoints' => !empty($profile['profile']['masaya_points']) ? $profile['profile']['masaya_points'][0]['masayaPoints'] : 0,
                'cancelled' => TransactionStatus::cancelled(),
                'cancelledByMasaya' => TransactionStatus::cancelledByMasaya(),
                'likes' => TransactionStatus::liked(),
                'cart' => TransactionStatus::cart(),
                'unpaid' => TransactionStatus::unpaid(),
                'paid' => TransactionStatus::paid(),
                'used' => TransactionStatus::used(),
                'earn' => TransactionStatus::earn(),
                'forfeited' => TransactionStatus::forfeited(),
                'voucher' => $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package']['voucher'],
                'travelPackage' => $transaction['transaction']['transaction_deal'][0]['transaction_travel_package_detail'][0]['travel_package'],

            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
}
