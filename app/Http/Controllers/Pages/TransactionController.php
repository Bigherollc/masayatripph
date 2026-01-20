<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Http\Resources\Transaction\HotelTransactionResource;
use App\Models\ActionHistory;
use App\Models\Hotel;
use App\Models\Transaction;
use App\Models\TransactionStatus;
use App\Models\TransactionType;
use App\Models\CancellationPolicy;
use App\Services\MasayaServices;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Room;
use App\Models\TransactionDeal;
use App\Models\TransactionHotelDetail;
use App\Models\GuestInformation;
use Carbon\Carbon;
use App\Models\TransactionActionHistory;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;

class TransactionController extends Controller
{
    public function index(Request $request, $type)
    {

        if (empty($request->input('dates'))) {
            $startDate = date('m/d/Y', strtotime('monday this week'));
            $endDate = date('m/d/Y', strtotime('sunday this week'));
        } else {
            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];
        }


        $query = Transaction::with('user')->with('transactionStatus');
        $trans_type = $type == 'room' ? 'Hotel' : 'Travel Package';

        $dateRange = $startDate . ' - ' . $endDate;



        $start = \Carbon\Carbon::createFromFormat('m/d/Y', $startDate)->startOfDay();
        $end = \Carbon\Carbon::createFromFormat('m/d/Y', $endDate)->endOfDay();

        $filterStart = \Carbon\Carbon::createFromFormat('m/d/Y', $startDate)->format('Y-m-d');
        $filterEnd   = \Carbon\Carbon::createFromFormat('m/d/Y', $endDate)->format('Y-m-d');

        if ($trans_type == 'Hotel') {
            $query->join('users', 'users.id', '=', 'transactions.userId')
                ->leftJoin('transactionDeals', 'transactionDeals.transactionId', '=', 'transactions.id')
                ->leftJoin('transactionStatus', 'transactionStatus.id', '=', 'transactions.transactionStatusId')
                ->leftJoin('transactionTypes', 'transactionTypes.id', '=', 'transactionDeals.transactionTypeId')
                ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
                ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
                ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
                ->join('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
                ->where('transactionTypes.transactionType', $trans_type)
                ->when($request->has('filterBy'), function ($query) use ($filterStart, $filterEnd, $request, $start, $end) {
                    if ($request->get('filterBy') == 'bookingDate') {
                        $query->where(function ($q) use ($filterStart, $filterEnd, $start, $end) {
                            $q->whereBetween('transactions.orderDate', [$filterStart, $filterEnd])
                                ->orWhere(function ($sq) use ($start, $end) {
                                    $sq->whereNull('transactions.orderDate')
                                        ->whereBetween('transactions.created_at', [$start, $end]);
                                });
                        });
                    } elseif ($request->get('filterBy') == 'stayDate') {

                        $query->where('transactionHotelDetails.checkIn', '>=', $filterStart)->where('transactionHotelDetails.checkOut', '<=', $filterEnd);
                    } elseif ($request->get('filterBy') == 'cancelationDate') {
                        $query->whereBetween('transactions.cancelledDate', [$filterStart, $filterEnd]);
                    } elseif ($request->get('filterBy') == 'all') {
                        $query->whereBetween('transactions.created_at', [$start, $end]);
                    }
                })
                ->when($request->filled('paymentStatus'), function ($query) use ($request) {
                    $query->where('transactions.transactionStatusId', (int)$request->get('paymentStatus'));
                }, function ($query) {
                    $query->whereIn('transactions.transactionStatusId', [
                        TransactionStatus::paid(),
                        TransactionStatus::cancelled(),
                        TransactionStatus::cancelledByMasaya()
                    ]);
                })
                ->orderBy('transactions.created_at', 'desc')
                ->select([
                    'transactionStatus.transactionStatus as status',
                    'transactions.id',
                    'transactions.transactionNumber',
                    'transactions.created_at',
                    'transactions.paymentMethod',
                    'transactions.specialRequest',
                    'transactions.totalPrice',
                    'transactions.unitPrice',
                    'transactions.amountPaid',
                    'transactions.transactionStatusId',
                    'transactions.currency',
                    'hotels.hotelName',
                    'roomTypes.type as roomType',
                    'rooms.date as stayDate',
                    'rooms.contractPrice',
                    'rooms.sellingPrice',
                    DB::raw('CONCAT(users.firstName, " ", users.lastName) AS guestName'),
                    'transactionHotelDetails.checkIn',
                    'transactionHotelDetails.checkOut',
                    'transactionHotelDetails.count as quantity'
                ]);
        } else {
            $query->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher');
        }

        //return $query->paginate(10);
        return view('transaction.' . $type . '.index', array_merge(
            $this->getPermission(),
            [
                'pageType' => 'withHeader',
                'transactions' => $query->paginate($request->get('perPage', 10)) ?? [],
                'dateRange' => $dateRange,
                'type' => $type,
            ]
        ));
    }

    public function index2(Request $request, $type)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if (empty($request->input('dates'))) {
                $startDate = date('m/d/Y', strtotime('monday this week'));
                $endDate = date('m/d/Y', strtotime('sunday this week'));
            } else {
                $filter = explode(' - ', $request->input('dates'));
                $startDate = $filter[0];
                $endDate = $filter[1];
            }

            $dateRange = $startDate . ' - ' . $endDate;

            $response = $client->request('GET', config('app.url') . '/api/transaction', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'type' => $type,
                    'filterBy' => $request->input('filterBy'),
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                ],
            ]);

            $transactions = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/user/list/3', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotels = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/travelPackage', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $travelPackages = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/transactionStatus', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionStatuses = json_decode($response->getBody()->getContents(), true);

            return $transactions;

            return view('transaction.' . $type . '.index', [
                'pageType' => 'withHeader',
                'transactions' => $transactions ?? [],
                'users' => $users,
                'hotels' => $hotels,
                'travelPackages' => $travelPackages,
                'dateRange' => $dateRange,
                'transactionStatuses' => $transactionStatuses,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create($type)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', config('app.url') . '/api/user/list/3', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotels = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/transactionStatus', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionStatuses = json_decode($response->getBody()->getContents(), true);

            $currencies = [
                'PHP', // Philippine Peso
                'USD', // US Dollar
                'CNY', // Chinese Yuan (RMB)
                'JPY', // Japanese Yen
                'IDR', // Indonesian Rupiah
                'KRW', // South Korean Won
            ];

            return view('transaction.' . $type . '.create', [
                'pageType' => 'withHeader',
                'users' => $users,
                'hotels' => $hotels,
                'transactionStatuses' => $transactionStatuses,
                'cancelled' => TransactionStatus::cancelled(),
                'cancelledByMasaya' => TransactionStatus::cancelledByMasaya(),
                'likes' => TransactionStatus::liked(),
                'cart' => TransactionStatus::cart(),
                'unpaid' => TransactionStatus::unpaid(),
                'paid' => TransactionStatus::paid(),
                'used' => TransactionStatus::used(),
                'earn' => TransactionStatus::earn(),
                'currencies' => $currencies,

            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request, $type)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            // $response = $client->request('GET', config('app.url').'/api/transaction/number', [
            //     'headers' => [
            //         'Accept' => 'application/json',
            //         'Authorization' => 'Bearer ' . $token,
            //     ],
            // ]);

            // $transactionNo = $response->getBody()->getContents();
            if (strpos($request->input('dates'), '-')) {
                $date = explode(' - ', $request->input('dates'));
            } else {
                $date[0] = $request->input('dates');
                $date[1] = date('Y-m-d', strtotime('+1 day ' . $request->input('dates')));
            }

            $response = $client->request('POST', config('app.url') . '/api/transaction/store', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'userId' => $request->input('userId'),
                    'date' => $request->input('dates'),
                    'rooms' => $request->input('rooms'),
                    'count' => $request->input('quantity'),
                    'totalPrice' => $request->input('originalTotalPrice'),
                    'subtotal' => $request->input('originalSubtotal'),
                    'checkIn' => date('Y-m-d', strtotime($date[0])),
                    'checkOut' => date('Y-m-d', strtotime($date[1])),
                    'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                    'transactionStatusId' => $request->input('transactionStatusId'),
                    'orderDate' => $request->input('orderDate'),
                    'type' => $type,
                    'travelPackageId' => $request->input('travelPackageId'),
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNo' => $request->input('mobileNo'),
                    'cancelledDate' => $request->input('cancelledDate'),
                    'reasonForCancellation' => $request->input('reasonForCancellation'),
                    'specialRequest' => $request->input('specialRequest'),
                    'currency' => $request->input('currency'),
                    'paymentMethod' => $request->input('paymentMethod'),
                    'amountPaid' => $request->input('amountPaid'),
                    'accumulatedMasayaPoints' => $request->input('accumulatedMasayaPoints'),
                    'isEmailEnabled' => $request->input('isEmailEnabled') == 'on' ? 1 : 0,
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

    public function show($type, $id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('GET', config('app.url') . '/api/transaction/get/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'type' => $type,
                ],
            ]);
            $transaction = json_decode($response->getBody()->getContents(), true);

            \Log::info('Transaction show', [
                'raw' => $transaction,
                'user_id' => $transaction['transaction']['userId'] ?? null,
            ]);
            $response = $client->request('GET', config('app.url') . '/api/user/list/3', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $users = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/hotel', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotels = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/travelPackage', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $travelPackages = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/transactionStatus', [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $transactionStatuses = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/customer/profile/' . $transaction['transaction']['userId'], [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $profile = json_decode($response->getBody()->getContents(), true);

            $currencies = [
                'PHP', // Philippine Peso
                'USD', // US Dollar
                'CNY', // Chinese Yuan (RMB)
                'JPY', // Japanese Yen
                'IDR', // Indonesian Rupiah
                'KRW', // South Korean Won
            ];

            return view('transaction.' . $type . '.show', [
                'pageType' => 'withHeader',
                'transaction' => $transaction['transaction'],
                'minimum' => $transaction['minimum'],
                'masayaPoints' => $transaction['masayaPoints'],
                'users' => $users,
                'hotels' => $hotels,
                'travelPackages' => $travelPackages,
                'transactionStatuses' => $transactionStatuses,
                'cancelled' => TransactionStatus::cancelled(),
                'cancelledByMasaya' => TransactionStatus::cancelledByMasaya(),
                'likes' => TransactionStatus::liked(),
                'cart' => TransactionStatus::cart(),
                'unpaid' => TransactionStatus::unpaid(),
                'paid' => TransactionStatus::paid(),
                'used' => TransactionStatus::used(),
                'earn' => TransactionStatus::earn(),
                'currencies' => $currencies,
                'userPoints' => data_get($profile, 'profile.masaya_points.0.masayaPoints', 0),

            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function computeMasayaPoints(Request $request, MasayaServices $masayaServices)
    {
        try {
            if ($request->input('paymentMethod') != 'Masaya Points') {
                $currency = $request->input('currency') == 'EP' ? 'PHP' : $request->input('currency');

                $masayaPoints = $masayaServices->convertToUsd($currency, $request->input('amountPaid'));

                return $masayaPoints;
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $type, $id)
    {
        try {
            // return $request->all();
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('PUT', config('app.url') . '/api/transaction/update/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'transactionNumber' => $request->input('transactionNumber'),
                    'userId' => $request->input('userId'),
                    'paymentReferenceNo' => $request->input('paymentReferenceNo'),
                    'transactionStatusId' => $request->input('transactionStatusId'),
                    'orderDate' => $request->input('orderDate'),
                    'roomId' => $request->input('roomId'),
                    'count' => $request->input('quantity'),
                    'type' => $type,
                    'travelPackageId' => $request->input('travelPackageId'),
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNo' => $request->input('mobileNo'),
                    'cancelledDate' => $request->input('cancelledDate'),
                    'reasonForCancellation' => $request->input('reasonForCancellation'),
                    'specialRequest' => $request->input('specialRequest'),
                    'currency' => $request->input('currency') == null ? $request->input('currencyValue') : $request->input('currency'),
                    'paymentMethod' => $request->input('paymentMethod') == null ? $request->input('paymentMethodValue') : $request->input('paymentMethod'),
                    'amountPaid' => $request->input('amountPaid'),
                    'accumulatedMasayaPoints' => $request->input('accumulatedMasayaPoints'),
                    'isEmailEnabled' => $request->input('isEmailEnabled') == 'on' ? 1 : 0,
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

    public function saveDetails(Request $request, $type, $id)
    {
        try {
            DB::beginTransaction();
            $transaction = Transaction::with('transactionDeal.transactionHotelDetail.room')->with('guestInformation')->find($id);

            if (!$transaction) {
                return redirect()->back()->with(['response' => ['message' => 'Error', 'errors' => ['Transaction not found']]]);
            }

            // Capture old details for comparison
            $oldConfirmationNo = null;
            if ($transaction->transactionDeal->isNotEmpty() && $transaction->transactionDeal->first()->transactionHotelDetail->isNotEmpty()) {
                $oldConfirmationNo = $transaction->transactionDeal->first()->transactionHotelDetail->first()->hotelConfirmationNo;
            }

            // Update basic transaction details
            $transaction->paymentReferenceNo = $request->input('paymentReferenceNo');
            $transaction->transactionStatusId = $request->input('transactionStatusId');
            $transaction->orderDate = $request->input('orderDate');
            $transaction->specialRequest = $request->input('specialRequest');
            $transaction->currency = $request->input('currency') ?? $transaction->currency;
            $transaction->paymentMethod = $request->input('paymentMethod') ?? $transaction->paymentMethod;
            $transaction->amountPaid = $request->input('amountPaid');

            if ($type == 'room' && !Auth::user()->isSuperAdmin()) {
                if ($transaction->transactionDeal->isNotEmpty() && $transaction->transactionDeal[0]->transactionHotelDetail->isNotEmpty()) {
                    $currentDetails = $transaction->transactionDeal[0]->transactionHotelDetail[0];
                    $policy = CancellationPolicy::where('hotelId', $currentDetails->hotelId)->first();
                    if ($policy) {
                        $checkInDate = Carbon::parse($currentDetails->checkIn);
                        $deadline = $checkInDate->subDays($policy->daysToCancel);

                        $newCheckIn = $request->input('checkIn');
                        $newCheckOut = $request->input('checkOut');

                        $datesChanged = ($newCheckIn != $currentDetails->checkIn || $newCheckOut != $currentDetails->checkOut);

                        if ($datesChanged && Carbon::now()->gt($deadline)) {
                            DB::rollBack();
                            return redirect()->back()->with(['response' => ['message' => 'DB Error', 'errors' => ['Cannot modify booking dates. The cancellation/modification period has passed.']]]);
                        }
                    }
                }
            }

            $emailTemplate = 'hotel-modification';
            $newConfirmationNo = $request->input('hotelConfirmationNo');
            $confirmationNoChanged = ($newConfirmationNo !== $oldConfirmationNo && !empty($newConfirmationNo));

            // Handle details update (Dates, Rooms, Quantity)
            if ($type == 'room') {
                $currentDetails = $transaction->transactionDeal->first()->transactionHotelDetail;
                $firstDetail = $currentDetails->first();
                $oldRoomId = $firstDetail->roomId;
                $currentRoom = Room::find($oldRoomId);

                $newCheckIn = $request->input('checkIn');
                $newCheckOut = $request->input('checkOut');
                $newQuantity = $request->input('quantity');

                // Check if dates or quantity changed
                $datesChanged = ($newCheckIn != $firstDetail->checkIn || $newCheckOut != $firstDetail->checkOut);
                $quantityChanged = ($newQuantity != $firstDetail->count);

                if ($datesChanged || $quantityChanged) {
                    $startDate = Carbon::parse($newCheckIn);
                    $endDate = Carbon::parse($newCheckOut);

                    $oldStart = Carbon::parse($firstDetail->checkIn);
                    $oldEnd = Carbon::parse($firstDetail->checkOut);
                    $oldDuration = $oldStart->diffInDays($oldEnd);
                    $newDuration = $startDate->diffInDays($endDate);

                    if ($oldDuration == 1 && $newDuration > 1) {
                        DB::rollBack();
                        return redirect()->back()->with(['response' => ['message' => 'DB Error', 'errors' => ['Cannot extend booking dates. For 1-night bookings, you can only modify the dates keeping the same duration.']]]);
                    }

                    // Identify needed rooms based on type and dates
                    // We need rooms for [startDate, endDate)
                    // Assuming we keep the same Room Type and Rate Plan
                    $roomTypeId = $currentRoom->roomTypeId;
                    $ratePlanId = $currentRoom->ratePlanId; // Need to ensure we stick to same plan

                    $neededRooms = Room::where('roomTypeId', $roomTypeId)
                        ->where('ratePlanId', $ratePlanId)
                        ->where('date', '>=', $startDate->format('Y-m-d'))
                        ->where('date', '<', $endDate->format('Y-m-d'))
                        ->get();

                    // Verify we found rooms for all nights
                    $daysDiff = $startDate->diffInDays($endDate);
                    if ($neededRooms->count() != $daysDiff) {
                        DB::rollBack();
                        return redirect()->back()->with(['response' => ['message' => 'DB Error', 'errors' => ['Rooms not available for the selected dates.']]]);
                    }

                    // Check availability for NEW rooms
                    // Note: If we are keeping some old rooms (overlapping dates), we need to accounting for self-usage.
                    // Simplest logic: Restore old usage first, then check new usage.

                    // 1. Restore/Increment old availability
                    foreach ($currentDetails as $detail) {
                        $r = Room::find($detail->roomId);
                        $r->availability += $detail->count;
                        $r->save();
                    }

                    // 2. Check and Decrement new availability
                    $newTotalPrice = 0;
                    $newSubTotal = 0;

                    foreach ($neededRooms as $room) {
                        if ($room->availability < $newQuantity) {
                            DB::rollBack();
                            // Revert: Complex if we saved some. But Transaction rollback handles DB changes.
                            return redirect()->back()->with(['response' => ['message' => 'DB Error', 'errors' => ["Not enough availability for date: " . $room->date]]]);
                        }
                        $room->availability -= $newQuantity;
                        $room->save();

                        $newTotalPrice += ($room->sellingPrice * $newQuantity);
                        $newSubTotal += $room->sellingPrice; // unit price
                    }

                    // 3. Update Transaction amounts
                    $transaction->totalPrice = $newTotalPrice;
                    $transaction->unitPrice = $newSubTotal; // Rough estimate if unit price varies or is aggregate

                    // 4. Delete old details and create new ones
                    TransactionHotelDetail::where('transactionDealsId', $transaction->transactionDeal->first()->id)->delete();

                    foreach ($neededRooms as $room) {
                        TransactionHotelDetail::create([
                            'transactionDealsId' => $transaction->transactionDeal->first()->id,
                            'roomId' => $room->id,
                            'count' => $newQuantity,
                            'hotelId' => $room->hotelId,
                            'checkIn' => $newCheckIn,
                            'checkOut' => $newCheckOut,
                            'hotelConfirmationNo' => $newConfirmationNo,
                        ]);
                    }
                } else if ($confirmationNoChanged) {
                    // Only Confirmation Number Changed - Update existing details
                    TransactionHotelDetail::where('transactionDealsId', $transaction->transactionDeal->first()->id)
                        ->update(['hotelConfirmationNo' => $newConfirmationNo]);

                    // Trigger 'hotel-confirmation' email if confirmation number changed
                    $emailTemplate = 'hotel-confirmation';
                }
            }

            // Save Guest Info
            $firstName = $request->input('firstName');
            $lastName = $request->input('lastName');
            $guestName = $firstName . ' ' . $lastName;
            $email = $request->input('email');
            $mobileNo = $request->input('mobileNo');

            if ($transaction->guestInformation->isNotEmpty()) {
                $guest = $transaction->guestInformation->first();
                $guest->fullName = $guestName;
                $guest->email = $email;
                $guest->mobileNo = $mobileNo;
                $guest->save();
            } else {
                GuestInformation::create([
                    'transactionId' => $id,
                    'fullName' => $guestName,
                    'email' => $email,
                    'mobileNo' => $mobileNo,
                ]);
            }

            // Save Cancellation info if applicable
            if (
                $transaction->transactionStatusId == TransactionStatus::cancelled() ||
                $transaction->transactionStatusId == TransactionStatus::cancelledByMasaya()
            ) {
                $transaction->cancelledDate = $request->input('cancelledDate');
                $transaction->reasonForCancellation = $request->input('reasonForCancellation');
            }

            $transaction->is_modified = true;
            $transaction->save();

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Update Transaction (Direct)',
                'description' => "Updated Details for {$transaction->transactionNumber}",
            ]);

            // Determine template based on changes
            if ($confirmationNoChanged) {
                $emailTemplate = 'hotel-confirmation';
            }

            $this->sendModificationMail($id, $emailTemplate);
            DB::commit();

            return redirect()->back()->with(['response' => ['message' => 'Transaction Updated Successfully!']]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with(['response' => ['message' => 'DB Error', 'errors' => [$e->getMessage()]]]);
        }
    }

    public function sendModificationMail($transactionId, $templateName = 'hotel-modification')
    {
        try {
            // Load necessary relationships
            $transaction = Transaction::with([
                'user',
                'guestInformation',
                'transactionDeal.transactionHotelDetail.room.roomType.hotel'
            ])->find($transactionId);

            if (!$transaction || !$transaction->user) {
                \Log::error('SendModificationMail: Transaction or User not found', ['id' => $transactionId]);
                return;
            }

            // Get Guest Info (fallback to User info if guest info missing)
            $user = $transaction->user;
            $firstName = $user->firstName;
            $lastName = $user->lastName;
            $customerEmail = $user->email;

            if ($transaction->guestInformation->isNotEmpty()) {
                $guest = $transaction->guestInformation->first();
                // If guest name is populated, use it
                $firstName = $guest->firstName ?? $user->firstName;
                $lastName = $guest->lastName ?? $user->lastName;
                $customerEmail = $guest->email ?? $user->email;
            }

            // Get Hotel Details
            $hotel = null;
            $checkIn = null;
            $checkOut = null;
            $roomType = 'N/A';
            $numberOfNights = 1;
            $numberOfGuests = 1;
            $hotelConfirmationNo = $transaction->transactionNumber; // Default to transaction number

            if ($transaction->transactionDeal->isNotEmpty()) {
                $deal = $transaction->transactionDeal->first();
                if ($deal->transactionHotelDetail->isNotEmpty()) {
                    $details = $deal->transactionHotelDetail->first();
                    $checkIn = $details->checkIn;
                    $checkOut = $details->checkOut;
                    $numberOfGuests = $details->count;
                    $hotelConfirmationNo = $details->hotelConfirmationNo ?? $transaction->transactionNumber;

                    $room = $details->room;
                    if ($room) {
                        $roomType = $room->roomType->bedConfiguration ?? $room->roomType->type ?? 'N/A';
                        $hotel = $room->roomType->hotel;
                    }
                }
            }

            if (!$hotel) {
                \Log::warning('SendModificationMail: Hotel details not found', ['id' => $transactionId]);
            }

            // Calculate Nights
            if ($checkIn && $checkOut) {
                $cIn = \Carbon\Carbon::parse($checkIn);
                $cOut = \Carbon\Carbon::parse($checkOut);
                $numberOfNights = max(1, $cIn->diffInDays($cOut));
            }

            $emailData = [
                'transaction_number' => $transaction->transactionNumber ?? '',
                'transaction_id' => $transaction->transactionNumber ?? '',
                'booking_confirmation_number' => $transaction->transactionNumber ?? '',

                'first_name' => $firstName ?? '',
                'last_name' => $lastName ?? '',
                'customer_name' => trim(($firstName ?? '') . ' ' . ($lastName ?? '')),
                'customer_email' => $customerEmail ?? '',

                'hotel_name' => $hotel->hotelName ?? 'N/A',
                'hotel_address' => ($hotel->address ?? '') . ' ' .
                    ($hotel->city ?? '') . ', ' .
                    ($hotel->country ?? ''),
                'check_in_date' => $checkIn ? date('D, F j, Y', strtotime($checkIn)) : 'N/A',
                'check_out_date' => $checkOut ? date('D, F j, Y', strtotime($checkOut)) : 'N/A',
                'number_of_nights' => $numberOfNights . ' night' . ($numberOfNights > 1 ? 's' : ''),
                'room_type' => $roomType,
                'number_of_guests' => $numberOfGuests,

                'amount_paid' => number_format($transaction->amountPaid ?? 0, 2),
                'total_amount_paid' => number_format($transaction->amountPaid ?? 0, 2),
                'currency_code' => $transaction->currency ?? 'PHP',
                'currency' => $transaction->currency ?? 'PHP',
                'payment_method' => $transaction->paymentMethod ?? 'N/A',
                'payment_reference_no' => $transaction->paymentReferenceNo ?? '',

                'cancellation_policy_url' => config('app.url') . '/bookingDetail/' . Crypt::encryptString($transaction->id),

                'booking_date' => date('F j, Y'),

                'hotel_email' => $hotel->email ?? '',

                // Correctly map hotel confirmation number
                'hotel_confirmation_code' => $hotelConfirmationNo,

                // Helper keys (camelCase)
                'transactionNumber' => $transaction->transactionNumber ?? '',
                'firstName' => $firstName ?? '',
                'lastName' => $lastName ?? '',
                'hotelName' => $hotel->hotelName ?? 'N/A',
                'checkInDate' => $checkIn ? date('D, F j, Y', strtotime($checkIn)) : '',
                'checkOutDate' => $checkOut ? date('D, F j, Y', strtotime($checkOut)) : '',
                'numberOfNights' => $numberOfNights . ' night' . ($numberOfNights > 1 ? 's' : ''),
                'roomType' => $roomType,
                'numberOfGuests' => $numberOfGuests,
                'amountPaid' => number_format($transaction->amountPaid ?? 0, 2),
                'paymentMethod' => $transaction->paymentMethod ?? 'N/A',
                'hotelConfirmationCode' => $hotelConfirmationNo,
                'bookingDate' => date('F j, Y'),
            ];

            // Send to User
            if ($hotel) {
                // If Confirmation, send to Admin/Library as well
                if ($templateName === 'hotel-confirmation') {
                    Mail::to('masayalibrary@gmail.com')->send(new DynamicEmail($templateName, $emailData, $user));
                }

                Mail::to($customerEmail)->send(new DynamicEmail($templateName, $emailData, $user));
                \Log::info("Sending $templateName email:", ['data' => $emailData, 'email' => $customerEmail]);
            } else {
                \Log::warning("SendModificationMail: Skipped sending $templateName email because hotel details were not found.", ['id' => $transactionId]);
            }
        } catch (\Exception $e) {
            \Log::error("Error sending $templateName email:", ['error' => $e->getMessage()]);
        }
    }


    public function delete($type, $id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('DELETE', config('app.url') . '/api/transaction/delete/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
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

    public function cancel(Request $request, $type, $id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $id = Crypt::decryptString($id);
            $response = $client->request('PUT', config('app.url') . '/api/transaction/cancel/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'reasonForCancellation' => $request->input('reasonForCancellation'),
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

    public function getHotelRooms($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $year = date('Y');

            $response = $client->request('GET', config('app.url') . '/api/transaction/getHotelRooms/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'startDate' => date('Y-m-d'),
                    'endDate' => $year . '-12-31',
                ],
            ]);
            $rooms = json_decode($response->getBody()->getContents(), true);

            return $rooms['rooms'];
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getRoomDates(Request $request)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $response = $client->request('GET', config('app.url') . '/api/public/room/dates/' . $request->input('roomTypeId') . '/' . $request->input('ratePlanId'), [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'No Auth',
                ],
                'json' => [
                    'currency' => $request->input('currency'),
                ],
            ]);
            $dates = json_decode($response->getBody()->getContents(), true);

            return $dates;
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getUserPoints($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $response = $client->request('GET', config('app.url') . '/api/customer/profile/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);

            $profile = json_decode($response->getBody()->getContents(), true);

            return !empty($profile['profile']['masaya_points']) ? $profile['profile']['masaya_points'][0]['masayaPoints'] : 0;
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getHotelBookings2($id)
    {
        try {
            $client = new \GuzzleHttp\Client([
                'verify' => config('app.env') === 'local' ? false : true,
            ]);
            $token = Auth::user()->createToken('auth_token')->plainTextToken;
            $id = Crypt::decryptString($id);

            $response = $client->request('GET', config('app.url') . '/api/transaction/getHotelBookingsForToday/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $bookings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/transaction/getFutureHotelBookings/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $futureBookings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/transaction/getPastHotelBookings/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $pastBookings = json_decode($response->getBody()->getContents(), true);

            $response = $client->request('GET', config('app.url') . '/api/hotel/' . $id, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);
            $hotel = json_decode($response->getBody()->getContents(), true);

            return view('bookings.index', [
                'pageType' => 'withHeader',
                'bookings' => $bookings['bookings'],
                'dates' => $bookings['dates'],
                'hotelSubCategory' => true,
                'hotel' => $hotel['hotel'],
                'futureBookings' => $futureBookings['bookings'],
                'futureDates' => $futureBookings['dates'],
                'pastBookings' => $pastBookings['bookings'],
                'pastDates' => $pastBookings['dates'],
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function getHotelBookings(Request $request, $id = null)
    {
        $id = $id ? Crypt::decryptString($id) : null;
        $hotel = Hotel::find($id);

        // Get the status from the request
        $status = $request->input('status', 'all');

        $transaction = Transaction::query()
            ->leftJoin('transactionDeals', 'transactionDeals.transactionId', '=', 'transactions.id')
            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
            ->leftJoin('ratePlans', 'ratePlans.id', '=', 'rooms.ratePlanId')
            ->leftJoin('hotels', 'hotels.id', '=', 'rooms.hotelId')
            ->leftJoin('guestInformation', 'guestInformation.transactionId', '=', 'transactions.id')
            ->select([
                'transactions.id',
                'transactions.transactionNumber',
                'transactionHotelDetails.checkIn',
                'transactionHotelDetails.checkOut',
                'roomTypes.type as roomType',
                'roomTypes.bedConfiguration as bedConfiguration',
                'guestInformation.fullName as guestName',
                'ratePlans.planName as roomPlanName',
                'hotels.hotelName as hotelName',
            ]);

        if ($id) {
            $transaction->where('transactionHotelDetails.hotelId', $id);
        }

        $transaction->where('transactions.transactionStatusId', 3)
            ->whereIn('transactionDeals.transactionTypeId', function ($query) {
                $query->select('id')
                    ->from('transactionTypes')
                    ->where('transactionType', 'Hotel');
            })
            ->groupBy('transactions.id');

        // Apply filters based on status
        if ($status === 'today' || $status == null) {
            $transaction->whereDate('transactionHotelDetails.checkIn', now()->toDateString());
        } elseif ($status === 'future') {
            $transaction->whereDate('transactionHotelDetails.checkIn', '>', now()->toDateString());
        } elseif ($status === 'past') {
            $transaction->whereDate('transactionHotelDetails.checkOut', '<', now()->toDateString());
        }

        $transaction = $transaction->orderBy('transactions.created_at', 'desc')->paginate()->withQueryString();

        return view('bookings.index', [
            'pageType' => 'withHeader',
            'bookings' => $transaction,
            'hotelSubCategory' => true,
            'hotel' => $hotel,
            'selectedStatus' => $status, // Pass status for dropdown selection
        ]);
    }


    public function updateBooking($id)
    {
        try {
            $masayaServices = new MasayaServices;
            $used = TransactionStatus::used();

            // Check if the status exists
            if (!$used) {
                return redirect()->back()->with([
                    'error' => 'Transaction status "Used" not found in database',
                    'pageType' => 'withHeader',
                ]);
            }

            $transaction = Transaction::find($id);

            // Check if transaction exists
            if (!$transaction) {
                return redirect()->back()->with([
                    'error' => 'Transaction not found',
                    'pageType' => 'withHeader',
                ]);
            }

            // Calculate Masaya Points if payment method is not Masaya Points
            if ($transaction->paymentMethod != 'Masaya Points') {
                try {
                    $currency = $transaction->currency == 'EP' ? 'PHP' : $transaction->currency;
                    $masayaPoints = $masayaServices->convertToUsd($currency, $transaction->totalPrice);
                    $transaction->accumulatedMasayaPoints = $masayaPoints;
                } catch (\Exception $e) {
                    // Log the currency conversion error but continue with the booking update
                    \Log::warning('Failed to calculate Masaya Points during booking update: ' . $e->getMessage());
                    // Set a default points value or keep the existing value
                    $transaction->accumulatedMasayaPoints = $transaction->accumulatedMasayaPoints ?? 0;
                }
            }

            $transaction->transactionStatusId = $used;
            $transaction->save();

            $currentUserId = Auth::id();
            if ($currentUserId && \App\Models\User::find($currentUserId)) {
                ActionHistory::create([
                    'userId' => $currentUserId,
                    'action' => 'Update Booking Status to Used',
                    'description' => 'Update the booking status with transaction number of ' . $transaction->transactionNumber . ' to used.',
                ]);
            } else {
                \Log::warning('Could not create ActionHistory: No users found in database and current user not authenticated');
            }

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Booking Status Updated!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with([
                'error' => $e->getMessage(),
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function convertPrice(Request $request)
    {
        try {
            $masayaServices = new MasayaServices;
            Session::put('currency', $request->input('currency'));

            return $masayaServices->convertValue($request->input('amount'));
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    private function getPermission(): array
    {
        return [
            'can_view' => Auth::guard('admin')->user()->hasPermissionTo('hotel management list'),
            'can_create' => Auth::guard('admin')->user()->hasPermissionTo('hotel management create'),
            'can_update' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update'),
            'can_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
            'can_update_delete' => Auth::guard('admin')->user()->hasPermissionTo('hotel management update') ||
                Auth::guard('admin')->user()->hasPermissionTo('hotel management delete'),
        ];
    }

    public function exportData(Request $request)
    {
        $query = Transaction::query();

        $query->join('users', 'users.id', '=', 'transactions.userId')
            ->leftJoin('transactionDeals', 'transactionDeals.transactionId', '=', 'transactions.id')
            ->leftJoin('transactionStatus', 'transactionStatus.id', '=', 'transactions.transactionStatusId')
            ->leftJoin('transactionTypes', 'transactionTypes.id', '=', 'transactionDeals.transactionTypeId')
            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
            ->join('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
            ->where('transactionTypes.transactionType', 'Hotel')

            // Payment status filter (same as index)
            ->when($request->filled('paymentStatus'), function ($query) use ($request) {
                $query->where('transactions.transactionStatusId', (int) $request->get('paymentStatus'));
            }, function ($query) {
                $query->whereIn('transactions.transactionStatusId', [
                    TransactionStatus::paid(),
                    TransactionStatus::cancelled(),
                    TransactionStatus::cancelledByMasaya(),
                ]);
            })

            ->orderBy('transactions.created_at', 'desc')

            // 🔑 SAME SELECT AS TABLE
            ->select([
                'transactions.id',
                'transactions.transactionNumber',
                'transactions.orderDate',
                DB::raw('CONCAT(users.firstName, " ", users.lastName) AS guestName'),
                'hotels.hotelName as merchantName',
                'roomTypes.type as productDescription',
                'rooms.date as desiredDate',
                'transactionHotelDetails.count as quantity',
                'transactions.unitPrice',
                'transactions.currency',
                'transactions.amountPaid',
                'transactionStatus.transactionStatus as status',
            ]);

        $transactions = $query->get();

        $fileName = 'hotel_transactions_export.csv';

        $headers = [
            "Content-Type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate",
            "Expires"             => "0",
        ];

        // ✅ SAME HEADERS AS TABLE
        $columns = [
            'ID',
            'Booking Date',
            'Booking Number',
            'Customer Name',
            'Merchant Name',
            'Product Description',
            'Desired Date',
            'Quantity',
            'Unit Price',
            'Currency / PTS',
            'Total Price',
            'Status',
        ];

        $callback = function () use ($transactions, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($transactions as $t) {
                fputcsv($file, [
                    $t->id,
                    $t->orderDate ? date('M d, Y', strtotime($t->orderDate)) : '--',
                    $t->transactionNumber,
                    $t->guestName ?? '-',
                    $t->merchantName ?? '-',
                    $t->productDescription ?? '-',
                    $t->desiredDate ? date('M d, Y', strtotime($t->desiredDate)) : '--',
                    $t->quantity ?? 0,
                    number_format($t->unitPrice, 2),
                    $t->currency ?? 'N/A',
                    number_format($t->amountPaid, 2),
                    $t->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
