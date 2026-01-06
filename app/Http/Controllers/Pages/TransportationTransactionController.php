<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\TransportBooking;
use Carbon\Carbon;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Preference\Models\Currency;

class TransportationTransactionController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (empty($request->input('dates'))) {
                $startDate = date('m/d/Y', strtotime('monday this week'));
                $endDate   = date('m/d/Y', strtotime('sunday this week'));
            } else {
                [$startDate, $endDate] = explode(' - ', $request->input('dates'));
            }

            $start = Carbon::createFromFormat('m/d/Y', $startDate)->startOfDay();
            $end   = Carbon::createFromFormat('m/d/Y', $endDate)->endOfDay();

            $dateRange = $startDate . ' - ' . $endDate;

            $query = TransportBooking::with('vehicle')
                ->orderBy('created_at', 'desc');

            if ($request->has('filterBy') && $request->get('filterBy') !== 'all' && $request->get('filterBy') != null) {
                if ($request->get('filterBy') === 'bookingDate') {
                    $query->whereBetween('created_at', [$start, $end]);
                } elseif ($request->get('filterBy') === 'travelDate') {
                    $query->whereBetween('pickup_date', [$start, $end]);
                }
            }

            if ($request->filled('status') && $request->status !== 'all') {
                if (in_array($request->status, ['paid', 'unpaid'])) {
                    $paymentStatus = [
                        'paid'   => 'paid',
                        'unpaid' => 'pending',
                    ];
                    $query->where('payment_status', $paymentStatus[$request->status]);
                } else {
                    $query->where('status', $request->status);
                }
            }


            $bookings = $query->paginate($request->get('perPage', 10));
            $currencies = Currency::get();
            return view('transportation.transactionDetail.index', [
                'pageType' => 'withHeader',
                'bookings' => $bookings,
                'dateRange' => $dateRange,
                'currencies' => $currencies,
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

            $response = $client->request('GET', config('app.url') . '/api/transportation', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transportations = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/user/list/3', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/transactionStatus', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionStatuses = json_decode($response->getBody()->getContents(), true);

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

    public function store(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client;
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url') . '/api/transaction/number', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionNo = $response->getBody()->getContents();

            $response = $client->request('POST', config('app.url') . '/api/transportation/transaction', [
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
                ],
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
