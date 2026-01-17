<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Dining;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionDiningDetails;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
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

            $response = $client->request('GET', config('app.url') . '/api/transactionDiningDetails', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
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

    public function index(Request $request)
    {

        if (empty($request->input('dates'))) {
            $startDate = date('m/d/Y', strtotime('monday this week'));
            $endDate = date('m/d/Y', strtotime('sunday this week'));
        } else {
            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];
        }

        $start = \Carbon\Carbon::createFromFormat('m/d/Y', $startDate)->startOfDay();
        $end = \Carbon\Carbon::createFromFormat('m/d/Y', $endDate)->endOfDay();
        $dateRange = $startDate . ' - ' . $endDate;

        $query = TransactionDiningDetails::with([
            'transactionDeals',
            'transactionDeals.transaction',
            'voucher.restaurant',
            'transactionDeals.transaction.transactionStatus',
        ])->whereHas('transactionDeals.transaction.user');

        // dd($request->all());
        if ($request->has('filterBy') && $request->get('filterBy') !== 'all' && $request->get('filterBy') !=  null) {
            if ($request->get('filterBy') === 'bookingDate') {
                // $query->whereHas('transactionDeals.transaction', function ($q) use ($start, $end) {
                //     $q->whereBetween('orderDate', [$start, $end]);
                // });
                $query->whereBetween('created_at', [$start, $end]);
            } elseif ($request->get('filterBy') === 'consumedDate') {
                $query->whereBetween('consumedAt', [$start, $end]);
            }
        } else {
            // dd($request->all(),$start, $end);
            if (!empty($request->input('dates'))) {
                // $query->whereHas('transactionDeals.transaction', function ($q) use ($start, $end) {
                //     $q->whereBetween('orderDate', [$start, $end]);
                // });
                $query->whereBetween('created_at', [$start, $end]);
            }
        }

        if ($request->filled('paymentStatus')) {
            $query->whereHas('transactionDeals.transaction', function ($q) use ($request) {
                $q->where('transactionStatusId', (int)$request->get('paymentStatus'));
            });
        }

        $transactionDiningDetails = $query->paginate($request->get('perPage', 10));

        // Step 6️⃣: Return to view
        return view('dining.transactionDetail.index', [
            'pageType' => 'withHeader',
            'transactionDiningDetails' => $transactionDiningDetails,
            'dateRange' => $dateRange,
            'today' => \Carbon\Carbon::today()->format('Y-m-d'),
        ]);
    }


    public function createOld()
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url') . '/api/user/list/3', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/dining', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $dinings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/transactionStatus', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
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
        // dd($request->all());
        try {
            // $client = new \GuzzleHttp\Client;
            // $token = Auth::user()->createToken('auth_token')->plainTextToken;

            // $response = $client->request('GET', config('app.url') . '/api/transaction/number', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);
            // $transactionNo = $response->getBody()->getContents();

            // $response = $client->request('GET', config('app.url') . '/api/transactionDiningDetails/voucherNo', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            //     'json' => [
            //         'diningId' => $request->input('diningId'),
            //     ],
            // ]);
            // $voucherNo = json_decode($response->getBody()->getContents(), true);

            // $response = $client->request('POST', config('app.url') . '/api/transactionDiningDetails/store', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            //     'json' => [
            //         'voucherNo' => str_replace('"', '', $voucherNo),
            //         'transactionNumber' => str_replace('"', '', $transactionNo),
            //         'userId' => $request->input('userId'),
            //         'paymentReferenceNo' => $request->input('paymentReferenceNo'),
            //         'transactionStatusId' => $request->input('transactionStatusId'),
            //         'consumedAt' => $request->input('consumedAt'),
            //         'roomId' => $request->input('roomId'),
            //         'quantity' => $request->input('quantity'),
            //         'diningId' => $request->input('diningId'),
            //     ],
            // ]);
            // $response = json_decode($response->getBody()->getContents(), true);
            $currentYear = date('Y');
            $count = Transaction::with('user')->where('transactionNumber', '!=', null)
                ->where('orderDate', '>=', $currentYear . '-01-01')
                ->where('orderDate', '<=', ($currentYear) . '-12-31')
                ->get()->count();
            $transactionNo = 'MTI-' . $currentYear . '-' . sprintf('%04d', $count + 1);

            $voucherNo = VoucherRestaurant::where('id', $request->input('diningId'))->first();

            $transaction = new Transaction([
                'userId' => $request->input('userId'),
                'transactionNumber' => str_replace('"', '', $transactionNo),
                'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                'transactionStatusId' => $request->input('transactionStatusId'),
                'orderDate' => $request->input('consumedAt'),
                'unitPrice' => $voucherNo->selling_price,
                'totalPrice' => $voucherNo->selling_price * $request->input('quantity'),
            ]);
            $transaction->save();
            $transactionTypeId = TransactionType::where('transactionType', 'Dining')->first()->id;
            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);
            $transactionDeal->save();

            $transactionDiningDetail = new TransactionDiningDetails([
                'transactionDealsId' => $transactionDeal->id,
                'voucher_id' => $request->input('diningId'),
                'voucherNo' => $voucherNo->unique,
                'count' => $request->input('quantity'),
                'consumedAt' => $request->input('consumedAt'),
            ]);

            $transactionDiningDetail->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(),
                'action' => 'Add Transaction Dining Detail',
                'description' => 'Added ' . $transaction->transactionNumber . ' in Transaction Dining Details',
            ]);
            return redirect()->route('diningTransactionDetail.index')->with('success', 'Dining Transaction created successfully!');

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

            // $response = $client->request('GET', config('app.url') . '/api/transactionDiningDetails/' . $id, [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);
            // $transactionDiningDetail = json_decode($response->getBody()->getContents(), true);

            // $response = $client->request('GET', config('app.url') . '/api/user/list/3', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);
            // $users = json_decode($response->getBody()->getContents(), true);

            // $response = $client->request('GET', config('app.url') . '/api/dining', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);
            // $dinings = json_decode($response->getBody()->getContents(), true);

            // $response = $client->request('GET', config('app.url') . '/api/transactionStatus', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);
            // $transactionStatuses = json_decode($response->getBody()->getContents(), true);
            // $id = Crypt::decryptString($id);

            // Fetch the Transaction Dining Detail with relationships
            $transactionDiningDetail = TransactionDiningDetails::with([
                'transactionDeals',
                'transactionDeals.transaction',
                'transactionDeals.transaction.user',
                'voucher.restaurant'
            ])->findOrFail($id);

            // Get the list of users (e.g., waiters, staff)
            $users = User::where('status', 1)->get();

            // Get dining vouchers (or restaurants)
            $dinings = VoucherRestaurant::all();

            // Get transaction statuses
            $transactionStatuses = TransactionStatus::all();
            // dd($transactionStatuses);
            return view('dining.transactionDetail.edit', [
                'pageType' => 'withHeader',
                'transactionDiningDetail' => $transactionDiningDetail,
                'users' => $users,
                'dinings' => $dinings,
                'transactionStatuses' => $transactionStatuses,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }


    public function update(Request $request, $id)
    {
        try {
            $id = Crypt::decryptString($id);
            // 1️⃣ Find the existing Transaction Dining Detail
            $transactionDiningDetail = TransactionDiningDetails::findOrFail($id);

            // 2️⃣ Find related TransactionDeal & Transaction
            $transactionDeal = TransactionDeal::findOrFail($transactionDiningDetail->transactionDealsId);
            $transaction = Transaction::findOrFail($transactionDeal->transactionId);
            $voucher = VoucherRestaurant::findOrFail($request->input('diningId'));
            // 3️⃣ Update Transaction table
            $transaction->update([
                'userId' => $request->input('userId'),
                'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                'transactionStatusId' => $request->input('transactionStatusId'),
                'orderDate' => $request->input('consumedAt'),
                'unitPrice' => $voucher->selling_price,
                'totalPrice' => $voucher->selling_price * $request->input('quantity'),
            ]);

            // 4️⃣ Update TransactionDiningDetails table

            $transactionDiningDetail->update([
                'voucher_id' => $voucher->id,
                'voucherNo' => $voucher->unique,
                'count' => $request->input('quantity'),
                'consumedAt' => $request->input('consumedAt'),
            ]);

            // 5️⃣ Record Action History
            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => auth()->id(),
                'action' => 'Update Transaction Dining Detail',
                'description' => 'Updated ' . $transaction->transactionNumber . ' in Transaction Dining Details',
            ]);

            // 6️⃣ Redirect to list with success message
            return redirect()
                ->route('diningTransactionDetail.index')
                ->with('success', 'Dining Transaction updated successfully!');
        } catch (\Exception $e) {
            // 7️⃣ Handle any errors
            \Log::error('Error updating Dining Transaction: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error updating Dining Transaction: ' . $e->getMessage());
        }
    }


    public function exportData(Request $request)
    {

        if (empty($request->input('dates'))) {
            $startDate = date('m/d/Y', strtotime('monday this week'));
            $endDate = date('m/d/Y', strtotime('sunday this week'));
        } else {
            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];
        }

        $start = \Carbon\Carbon::createFromFormat('m/d/Y', $startDate)->startOfDay();
        $end = \Carbon\Carbon::createFromFormat('m/d/Y', $endDate)->endOfDay();

        $query = TransactionDiningDetails::with([
            'transactionDeals.transaction',
            'transactionDeals.transaction',
            'voucher.restaurant',
            'transactionDeals.transaction.transactionStatus',
        ])->whereHas('transactionDeals.transaction.user');

        // dd($request->all());
        if ($request->has('filterBy') && $request->get('filterBy') !== 'all') {
            if ($request->get('filterBy') === 'bookingDate') {
                $query->whereHas('transactionDeals.transaction', function ($q) use ($start, $end) {
                    $q->whereBetween('orderDate', [$start, $end]);
                });
            } elseif ($request->get('filterBy') === 'consumedDate') {
                $query->whereBetween('consumedAt', [$start, $end]);
            }
        }

        if ($request->filled('paymentStatus')) {
            $query->whereHas('transactionDeals.transaction', function ($q) use ($request) {
                $q->where('transactionStatusId', (int)$request->get('paymentStatus'));
            });
        }

        $transactionDiningDetails = $query->get();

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


        $columns = [
            // 'ID',
            'Booking Date',
            'Booking Number',
            'Customer Name',
            'Merchant Name',
            'Voucher Name',
            'Validity Date',
            'Quantity',
            'Unit Price',
            'Currency / PTS',
            'Total Price',
            'Redemption Date',
            'Status',
        ];


        $callback = function () use ($transactionDiningDetails) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                // 'ID',
                'Booking Date',
                'Booking Number',
                'Customer Name',
                'Merchant Name',
                'Voucher Name',
                'Validity Date',
                'Quantity',
                'Unit Price',
                'Currency / PTS',
                'Total Price',
                'Redemption Date',
                'Status',
            ]);

            $today = \Carbon\Carbon::today()->format('Y-m-d');
            $i = 0;
            foreach ($transactionDiningDetails as $detail) {

                // --- Safe values ---
                $transaction = $detail->transactionDeals->transaction ?? null;
                $voucher = $detail->voucher ?? null;
                $restaurant = $voucher->restaurant ?? null;

                $consumedAt = $detail->consumedAt ?? null;
                $validityTo = $voucher->validity_to ?? null;

                // --- Status logic (same as Blade) ---
                if ($consumedAt && $consumedAt !== '0000-00-00') {
                    $status = 'Redeemed';
                } elseif ($consumedAt === '0000-00-00' && $validityTo && $validityTo >= $today) {
                    $status = 'Active';
                } else {
                    $status = 'Cancelled';
                }

                // --- Payment method ---
                $paymentMethod = $transaction->paymentMethod ?? '-';
                $currencyOrPts = $paymentMethod === 'Masaya Points' ? 'PTS' : $transaction->currency;

                // --- Customer name ---
                $user = $transaction->user ?? null;
                $customerName = $user
                    ? trim(($user->firstName ?? '') . ' ' . ($user->lastName ?? ''))
                    : 'N/A';

                $i++;
                $row = [
                    // $i,
                    $detail->created_at ? $detail->created_at->format('M d, Y') : 'N/A',
                    $transaction->transactionNumber ?? 'N/A',
                    $customerName,
                    $restaurant->name ?? 'N/A',
                    $voucher->name ?? 'N/A',
                    $validityTo ?? 'N/A',
                    $detail->count ?? 'N/A',
                    $voucher->selling_price ?? 'N/A',
                    $currencyOrPts,
                    $transaction->amountPaid ?? 'N/A',
                    ($consumedAt && $consumedAt !== '0000-00-00')
                        ? date('M d, Y', strtotime($consumedAt))
                        : 'Not Consumed',
                    $status,
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };


        return response()->stream($callback, 200, $headers);
    }
}
