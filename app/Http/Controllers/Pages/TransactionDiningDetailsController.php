<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Dining;
use App\Models\TransactionDiningDetails;
use App\Models\TransactionStatus;
use App\Models\User;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Modules\Dining\Models\VoucherRestaurant;

class TransactionDiningDetailsController extends Controller
{
    public function indexOld()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/transactionDiningDetails', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $transactionDiningDetails = json_decode($response->getBody()->getContents(), true);

            return view('dining.transactionDetail.index', [
                'pageType' => 'withHeader',
                'transactionDiningDetails' => $transactionDiningDetails['transactionDiningDetails'],
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function index()
    {
        try {
            // Fetch transaction dining details directly from the database using Eloquent
            $transactionDiningDetails = TransactionDiningDetails::with(['transactionDeals', 'transactionDeals','transactionDeals.transaction.user', 'voucher.restaurant'])->get(); // Adjust this query as needed (e.g., with filters)

            return view('dining.transactionDetail.index', [
                'pageType' => 'withHeader',
                'transactionDiningDetails' => $transactionDiningDetails,
            ]);
        } catch (\Exception $e) {
            // Catch general exceptions and handle them
            throw new \Exception($e->getMessage());
        }
    }

    public function createOld()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/user/list/3', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/transactionStatus', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $transactionStatuses = json_decode($response->getBody()->getContents(), true);

            return view('dining.transactionDetail.create', [
                'pageType' => 'withHeader',
                'users' => $users,
                'dinings' => $dinings['dinings'] ?? [],
                'transactionStatuses' => $transactionStatuses,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            // Get users with a specific role (e.g., role_id = 3)
            $users = User::where('status', 1)->get(); // Adjust field name if different

            // Get all dining records
            $dinings = Dining::all(); // Adjust model name if needed
            $vouchers = VoucherRestaurant::all(); // Adjust model name if needed

            // Get all transaction statuses
            $transactionStatuses = TransactionStatus::all(); // Adjust model name if needed

            return view('dining.transactionDetail.create', [
                'pageType' => 'withHeader',
                'users' => $users,
                'dinings' => $dinings,
                'transactionStatuses' => $transactionStatuses,
                'vouchers' => $vouchers
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url').'/api/transaction/number', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $transactionNo = $response->getBody()->getContents();

            $response = $client->request('GET', config('app.url').'/api/transactionDiningDetails/voucherNo', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'diningId' => $request->input('diningId'),
                ],
            ]);
            $voucherNo = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('POST', config('app.url').'/api/transactionDiningDetails/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
                'json' => [
                    'voucherNo' => str_replace('"', '', $voucherNo),
                    'transactionNumber' => str_replace('"', '', $transactionNo),
                    'userId' => $request->input('userId'),
                    'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                    'transactionStatusId' => $request->input('transactionStatusId'),
                    'consumedAt' => $request->input('consumedAt'),
                    'roomId' => $request->input('roomId'),
                    'quantity' => $request->input('quantity'),
                    'diningId' => $request->input('diningId'),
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

            $response = $client->request('GET', config('app.url').'/api/transactionDiningDetails/'.$id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $transactionDiningDetail = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/user/list/3', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url').'/api/transactionStatus', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer '.$token,
                ],
            ]);
            $transactionStatuses = json_decode($response->getBody()->getContents(), true);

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

    public function exportData(Request $request)
    {
        $transactionDiningDetails = TransactionDiningDetails::with([
            'transactionDeals',
            'transactionDeals',
            'transactionDeals.transaction.user',
            'voucher.restaurant'
        ])->get();

        if ($transactionDiningDetails->count() === 0) {
            return back()->with('errors', 'No dining transactions found to export.');
        }

        $fileName = 'dining_transactions_report.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];


        $columns = ['SI', 'Transaction ID', 'Merchant', 'Guest Name', 'Voucher Name', 'Voucher No', 'Count', 'Consumed At', 'Created At'];

        $callback = function() use ($transactionDiningDetails, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $i = 0;
            foreach ($transactionDiningDetails as $detail) {

                $i++;
                $merchantName = $detail->voucher->restaurant->name ?? '';

                $guestName = '';
                if (isset($detail->transactionDeals->transaction->user)) {
                    $guestName = ($detail->transactionDeals->transaction->user->firstName ?? '') . ' ' . ($detail->transactionDeals->transaction->user->lastName ?? '');
                }

                $voucherName = $detail->voucher->name ?? '';

                $row = [
                    'SI'             => $i,
                    'Transaction ID' => $detail->id,
                    'Merchant'       => $merchantName,
                    'Guest Name'     => trim($guestName),
                    'Voucher Name'   => $voucherName,
                    'Voucher No'     => $detail->voucherNo,
                    'Count'          => $detail->count,
                    'Consumed At'    => $detail->consumedAt ? date('F j, Y g:i a', strtotime($detail->consumedAt)) : 'N/A',
                    'Created At'     => date('F j, Y g:i a', strtotime($detail->created_at)),
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
