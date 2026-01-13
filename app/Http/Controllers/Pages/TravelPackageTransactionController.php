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
                'guestInformation.fullname as guest_name',
                'merchants.merchantName as merchant_name',
                'transactions.transactionNumber',
                'vouchers.voucherName as voucher_name',
                'transactionTravelPackageDetails.count as quantity',
                'transactionTravelPackageDetails.desiredDate as desired_date',
                'transactionStatus.transactionStatus as status',
                'transactions.currency'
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
            $transaction = Transaction::with([
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantPolicy',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions',
                'guestInformation',
                'user',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion',
                'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion',
            ])->find($id);

            if (!$transaction) {
                return response()->json([
                    'error' => 'Transaction not found'
                ], 404);
            }

            $masayaPoints = 0;

            if (
                $transaction->transactionDeal &&
                $transaction->transactionDeal->count() &&
                $transaction->transactionDeal[0]->transactionTravelPackageDetail
            ) {
                foreach ($transaction->transactionDeal[0]->transactionTravelPackageDetail as $detail) {
                    $masayaPoints +=
                        ($detail->travelPackage->voucher->masayaPoints ?? 0)
                        * ($detail->count ?? 0);
                }
            }

            return response()->json([
                'transaction' => $transaction,
                'masayaPoints' => $masayaPoints
            ], 200);
        } catch (\Throwable $e) {
            \Log::error('Transaction details error', [
                'id' => $id,
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Something went wrong'
            ], 500);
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
            $id = Crypt::decryptString($id);

            $response = $this->getTransactionDetails($id);
            $data = $response->getData(true);
            if (isset($data['error'])) {
                return redirect()->back()->with('error', $data['error']);
            }
            // if (!isset($data['transaction'])) {
            //     return redirect()
            //         ->route('transaction.travelPackage.index')
            //         ->with('error', 'Transaction not found.');
            // }

            $transaction = $data['transaction'];
            $masayaPoints = $data['masayaPoints'] ?? 0;

            $transactionStatuses = $this->getTransactionStatus()->getData(true);
            $bookingStatuses = $this->getBookingStatus()->getData(true);

            // SAFE extraction
            $deal = data_get($transaction, 'transaction_deal.0');
            $detail = data_get($deal, 'transaction_travel_package_detail.0');
            $travelPackage = data_get($detail, 'travel_package');
            $voucher = data_get($travelPackage, 'voucher');

            $profile = null;
            if (!empty($transaction['userId'])) {
                $profile = User::with('masayaPoints')->find($transaction['userId']);
            }

            return view('transaction.travelPackage.edit', [
                'pageType' => 'withHeader',
                'transaction' => $transaction,
                'masayaPoints' => $masayaPoints,
                'currencies' => ['PHP', 'USD', 'CNY', 'JPY', 'IDR', 'KRW'],
                'transactionStatuses' => $transactionStatuses,
                'bookingStatus' => $bookingStatuses,
                'userPoints' => $profile?->masayaPoints?->available_points ?? 0,

                // statuses
                'cancelled' => TransactionStatus::cancelled(),
                'cancelledByMasaya' => TransactionStatus::cancelledByMasaya(),
                'likes' => TransactionStatus::liked(),
                'cart' => TransactionStatus::cart(),
                'unpaid' => TransactionStatus::unpaid(),
                'paid' => TransactionStatus::paid(),
                'used' => TransactionStatus::used(),
                'earn' => TransactionStatus::earn(),
                'forfeited' => TransactionStatus::forfeited(),

                // SAFE objects
                'travelPackage' => $travelPackage,
                'voucher' => $voucher,
            ]);
        } catch (\Throwable $e) {
            \Log::error('Transaction edit error', [
                'id' => $id,
                'message' => $e->getMessage()
            ]);

            return redirect()
                ->route('transaction.travelPackage.index')
                ->with('error', 'Unable to load transaction.');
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
            'ID',
            'Transaction No.',
            'Travel Package',
            'Quantity',
            'Merchant',
            'User',
            'Order Date',
            'Desired Date',
            'Payment Method',
            'Amount Paid',
            'Status'
        ];
        $callback = function () use ($transactionTravelDetails, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactionTravelDetails as $detail) {
                fputcsv($file, [
                    $detail->id,
                    $detail->transactionNumber,
                    $detail->travel_package_name,
                    $detail->quantity,
                    $detail->merchant_name ?? '-',
                    $detail->guest_name ?? '-',
                    $detail->order_date ? date('M j, Y', strtotime($detail->order_date)) : '--',
                    $detail->desired_date ? date('M j, Y', strtotime($detail->desired_date)) : '--',
                    $detail->payment_method,
                    ($detail->currency ?? '') . ' ' . number_format($detail->amount_paid, 2),
                    $detail->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
