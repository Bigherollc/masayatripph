<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\BookingStatus;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class TravelPackageTransactionController extends Controller
{
    public function index(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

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
            //
            //            $response = $client->request('GET', config('app.url').'/api/travelPackage/transaction/all', [
            //                'headers' => [
            //                    'Accept' => 'application/json',
            //                    'Authorization' => 'Bearer '.$token,
            //                ],
            //            ]);
            //            $transactions = json_decode($response->getBody()->getContents(), true);
            //
            //            $response = $client->request('GET', config('app.url').'/api/transactionStatus', [
            //                'headers' => [
            //                    'Accept' => 'application/json',
            //                    'Authorization' => 'Bearer '.$token,
            //                ],
            //            ]);
            //            $transactionStatuses = json_decode($response->getBody()->getContents(), true);

            //            $transactions = Transaction::whereHas('transactionDeal.transactionTravelPackageDetail')
            //                ->with('user')
            //                ->with('guestInformation')
            //                ->with('transactionStatus')
            //                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher')
            //                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant')
            //                ->paginate(10);

            $query = Transaction::query()
                ->join('guestInformation', 'guestInformation.transactionId', '=', 'transactions.id')
                ->join('transactionStatus', 'transactionStatus.id', '=', 'transactions.transactionStatusId')
                ->join('transactionDeals', 'transactionDeals.transactionId', '=', 'transactions.id')
                ->join('transactionTravelPackageDetails', 'transactionTravelPackageDetails.transactionDealsId', '=', 'transactionDeals.id')
                ->join('travelPackages', 'transactionTravelPackageDetails.travelPackageId', '=', 'travelPackages.id')
                ->leftJoin('merchants', 'travelPackages.merchantId', '=', 'merchants.id')
                ->leftJoin('vouchers', 'travelPackages.voucherId', '=', 'vouchers.id');

            if ($request->has('filterBy') && $request->get('filterBy') !== 'all' && $request->get('filterBy') !=  null) {
                if ($request->get('filterBy') === 'bookingDate') {
                    $query->whereBetween('transactions.orderDate', [$start, $end]);
                } elseif ($request->get('filterBy') === 'tour') {
                    $query->whereBetween('transactionTravelPackageDetails.desiredDate', [$start, $end]);
                }
            } else {
                if (!empty($request->input('dates'))) {
                    $query->whereBetween('transactions.orderDate', [$start, $end]);
                }
            }

            if ($request->has('paymentStatus') && $request->get('paymentStatus')) {
                $query->where('transactions.transactionStatusId', (int)$request->get('paymentStatus'));
            }

            $transactions = $query->select([
                'transactions.id',
                'transactions.orderDate as order_date',
                'transactions.amountPaid as amount_paid',
                'transactions.paymentMethod as payment_method',
                'transactions.currency',
                'guestInformation.fullname as guest_name',
                'merchants.merchantName as merchant_name',
                'transactions.transactionNumber',
                'vouchers.voucherName as voucher_name',
                'transactionTravelPackageDetails.count as quantity',
                'transactionTravelPackageDetails.desiredDate as desired_date',
                'transactionStatus.transactionStatus as status',
                'transactions.currency',
                'transactions.totalPrice',
                'transactions.unitPrice',
                'transactions.created_at',
            ])
                ->orderBy('order_date', 'desc')
                ->paginate($request->get('perPage', 10));

            //return $transactions;
            return view('transaction.travelPackage.index', [
                'pageType' => 'withHeader',
                'transactions' => $transactions,
                'dateRange' => $dateRange,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getTransactionDetails($id)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantPolicy')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions')
                ->with('guestInformation')
                ->with('user')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion')
                ->find($id);

            if (!$transaction) {
                \Log::info('Transaction travel edit', [
                    'raw' => $transaction,
                ]);
                return response()->json(['error' => 'Transaction not found or invalid ID.'], 404);
            }

            $masayaPoints = 0;
            if (isset($transaction['transactionDeal'][0]['transactionTravelPackageDetail'])) {
                foreach ($transaction['transactionDeal'][0]['transactionTravelPackageDetail'] as $detail) {
                    if (isset($detail['travelPackage']['voucher']['masayaPoints'])) {
                        $masayaPoints += ($detail['travelPackage']['voucher']['masayaPoints'] * $detail['count']);
                    }
                }
            }

            return response()->json(['transaction' => $transaction, 'masayaPoints' => $masayaPoints], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function getTransactionStatus()
    {
        try {
            $transactionStatuses = TransactionStatus::get();

            return response()->json($transactionStatuses, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getBookingStatus()
    {
        try {
            $bookingStatuses = BookingStatus::get();

            return response()->json($bookingStatuses, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show(Request $request, $id)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);
            // $response = $client->request('GET', config('app.url').'/api/travelPackage/transaction/'.$id, [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer '.$token,
            //     ],
            // ]);
            // $transaction = json_decode($response->getBody()->getContents(), true);
            // $transaction = $this->getTransactionDetails($id);

            // $response = $client->request('GET', config('app.url').'/api/transactionStatus', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer '.$token,
            //     ],
            // ]);
            // $transactionStatuses = json_decode($response->getBody()->getContents(), true);
            // $transactionStatuses = $this->getTransactionStatus();

            $currencies = [
                'PHP', // Philippine Peso
                'USD', // US Dollar
                'CNY', // Chinese Yuan (RMB)
                'JPY', // Japanese Yen
                'IDR', // Indonesian Rupiah
                'KRW', // South Korean Won
            ];

            // $response = $client->request('GET', config('app.url').'/api/customer/profile/'.$transaction['transaction']['userId'], [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer '.$token,
            //     ],
            // ]);

            // $profile = json_decode($response->getBody()->getContents(), true);
            // $bookingStatuses = $this->getTransactionStatus();

            $transaction = $this->getTransactionDetails($id)->getData(true);

            if (isset($transaction['error'])) {
                return redirect()->back()->with('error', $transaction['error']);
            }

            $transactionStatuses = $this->getTransactionStatus()->getData(true);
            $bookingStatuses = $this->getBookingStatus()->getData(true);

            \Log::info('Transaction travel edit', [
                'raw' => $transaction,
                'user_id' => $transaction['transaction']['userId'] ?? null,
            ]);

            $profile = User::with('customer', 'masayaPoints')->find($transaction['transaction']['userId']);

            if (!$profile) {
                return redirect()->back()->with('error', 'Use profile not found.');
            }

            return view('transaction.travelPackage.edit', [
                'pageType' => 'withHeader',
                'transaction' => $transaction['transaction'],
                'masayaPoints' => $transaction['masayaPoints'],
                'currencies' => $currencies,
                'transactionStatuses' => $transactionStatuses,
                // 'userPoints' => data_get($profile, 'profile.masaya_points.0.masayaPoints', 0),
                'userPoints' => $profile->masayaPoints->available_points ?? 0,
                'cancelled' => TransactionStatus::cancelled(),
                'cancelledByMasaya' => TransactionStatus::cancelledByMasaya(),
                'likes' => TransactionStatus::liked(),
                'cart' => TransactionStatus::cart(),
                'unpaid' => TransactionStatus::unpaid(),
                'paid' => TransactionStatus::paid(),
                'used' => TransactionStatus::used(),
                'earn' => TransactionStatus::earn(),
                'voucher' => data_get($transaction, 'transaction.transaction_deal.0.transaction_travel_package_detail.0.travel_package.voucher'),
                'travelPackage' => data_get($transaction, 'transaction.transaction_deal.0.transaction_travel_package_detail.0.travel_package'),
                'bookingStatus' => $bookingStatuses,
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }


    public function exportData(Request $request)
    {
        $transactionTravelDetails = Transaction::query()
            ->join('guestInformation', 'guestInformation.transactionId', '=', 'transactions.id')
            ->join('transactionStatus', 'transactionStatus.id', '=', 'transactions.transactionStatusId')
            ->join('transactionDeals', 'transactionDeals.transactionId', '=', 'transactions.id')
            ->join('transactionTravelPackageDetails', 'transactionTravelPackageDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->join('travelPackages', 'transactionTravelPackageDetails.travelPackageId', '=', 'travelPackages.id')
            ->leftJoin('merchants', 'travelPackages.merchantId', '=', 'merchants.id')
            ->leftJoin('vouchers', 'travelPackages.voucherId', '=', 'vouchers.id')
            ->select([
                'transactions.id',
                'transactions.orderDate as order_date',
                'transactions.amountPaid as amount_paid',
                'transactions.paymentMethod as payment_method',
                'guestInformation.fullname as guest_name',
                'merchants.merchantName as merchant_name',
                'transactions.transactionNumber',
                'vouchers.voucherName as voucher_name',
                'transactionTravelPackageDetails.count as quantity',
                'transactionTravelPackageDetails.desiredDate as desired_date',
                'transactionStatus.transactionStatus as status',
                'transactions.currency',
                'transactions.totalPrice',
                'transactions.unitPrice',
                'transactions.created_at',
            ])
            ->orderBy('order_date', 'desc')
            ->get();

        if ($transactionTravelDetails->count() === 0) {
            return back()->with('errors', 'No travel transactions found to export.');
        }

        $fileName = 'travelPacakage_transactions_report.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];


        $columns = [
            // 'ID',
            'BOOKING DATE',
            'BOOKING NUMBER',
            'CUSTOMER NAME ',
            'MERCHANT NAME',
            'PRODUCT DESCRIPTION',
            'DESIRED DATE',
            'QUANTITY',
            'UNIT PRICE ',
            'CURRENCY OR PTS ',
            'TOTAL PRICE',
            'Status'
        ];
        $callback = function () use ($transactionTravelDetails, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactionTravelDetails as $detail) {
                fputcsv($file, [
                    // $detail->id,
                    $detail->order_date ? date('M j, Y', strtotime($detail->order_date)) : date('M d, Y', strtotime($detail->created_at)),
                    $detail->transactionNumber,
                    $detail->guest_name ?? '-',
                    $detail->merchant_name ?? '-',
                    $detail->voucher_name ?? '-',
                    $detail->desired_date ? date('M j, Y', strtotime($detail->desired_date)) : '--',
                    $detail->quantity,
                    $detail->unitPrice,
                    $detail->payment_method === 'Masaya Points' ? 'PTS' : $detail->currency ?? 'N/A',
                    number_format($detail->amount_paid, 2),
                    $detail->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
