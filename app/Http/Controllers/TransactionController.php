<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\TransactionRequest;
use App\Mail\Hotel\AdminCancellation;
use App\Mail\Hotel\AdminCustomerCancellation;
use App\Mail\Hotel\CustomerCancellation;
use App\Mail\Hotel\CustomerConfirmation;
use App\Mail\Hotel\HotelCancellation;
use App\Mail\Hotel\HotelConfirmation;
use App\Models\ActionHistory;
use App\Models\CancellationPolicy;
use App\Models\GuestInformation;
use App\Models\Hotel;
use App\Models\MemberMasayaPoint;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use App\Models\TransactionTravelPackageDetail;
use App\Models\TransactionType;
use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\EmailTemplates\Emails\DynamicEmail;
use Wsjmnh\Alipay\Alipay;

class TransactionController extends Controller
{
    public $confirmBookingRequest;

    public function __construct()
    {
        $this->confirmBookingRequest = new ConfirmBookingRequest;
    }

    public function fetchAllTransactions(Request $request)
    {

        try {
            $query = Transaction::with('user')->with('transactionStatus');
            $type = $request->get('type') == 'room' ? 'Hotel' : 'Travel Package';
            $transactionTypeId = TransactionType::where('transactionType', $type)->first()->id;
            $startDate = date('Y-m-d', strtotime($request->get('startDate')));
            $endDate = date('Y-m-d', strtotime($request->get('endDate')));

            if ($type == 'Hotel') {
                $query->whereHas('transactionDeal', function ($deal) use ($transactionTypeId) {
                    $deal->where('transactionTypeId', $transactionTypeId);
                })
                    ->whereHas('transactionDeal.transactionHotelDetail.room.ratePlan')
                    ->with('guestInformation')
                    ->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')
                    ->with('transactionDeal.transactionHotelDetail.room.ratePlan');

                if (Auth::user()->isHotelAdmin()) {
                    $hotelId = Auth::user()->hotelDetails()->hotelId;
                    $query->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($hotel) use ($hotelId) {
                        $hotel->where('id', $hotelId);
                    });
                }

                if ($request->get('filterBy') == 'bookingDate') {
                    $query->where('orderDate', '>=', $startDate)->where('orderDate', '<=', $endDate);
                } elseif ($request->get('filterBy') == 'stayDate') {
                    $query->whereHas('transactionDeal.transactionHotelDetail.room', function ($room) use ($startDate, $endDate) {
                        $room->where('date', '>=', $startDate)->where('date', '<=', $endDate);
                    });
                }
                // else
                // {
                //     $query->whereHas('transactionDeal.transactionHotelDetail.room', function ($room) use ($startDate, $endDate, $query){
                //         $room->where('date', '>=', $startDate)->where('date', '<=', $endDate);
                //         $query->orWhere('orderDate', '>=', $startDate)->where('orderDate', '<=', $endDate);
                //     });
                // }
            } else {
                $query->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher');
            }

            $transactions = $query->get();

            return response()->json(['message' => 'success', 'transactions' => $transactions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateTransactionNo()
    {
        try {
            $paid = TransactionStatus::paid();
            $currentYear = date('Y');
            $count = Transaction::with('user')->where('transactionNumber', '!=', null)
                ->where('orderDate', '>=', $currentYear . '-01-01')
                ->where('orderDate', '<=', ($currentYear) . '-12-31')
                ->get()->count();
            $transactionNo = 'MTI-' . $currentYear . '-' . sprintf('%04d', $count + 1);

            // return $transactionNo;
            return response()->json($transactionNo, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function storeTransaction(TransactionRequest $request)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $transaction = new Transaction([
    //             'userId' => $request->input('userId'),
    //             'transactionNumber' => $request->input('transactionNumber'),
    //             'paymentReferenceNo' => $request->input('paymentReferenceNo'),
    //             'transactionStatusId' => $request->input('transactionStatusId'),
    //             'orderDate' => $request->input('orderDate'),
    //         ]);
    //         $transaction->save();

    //         $type = $request->get('type') == 'room' ? 'Hotel' : 'Travel Package';
    //         $transactionTypeId = TransactionType::where('transactionType', $type)->first()->id;
    //         $transactionDeal = new TransactionDeal([
    //             'transactionId' => $transaction->id,
    //             'transactionTypeId' => $transactionTypeId,
    //         ]);
    //         $transactionDeal->save();

    //         if($type == 'Hotel')
    //         {
    //             $room = Room::find($request->input('roomId'));
    //             $transaction->unitPrice = $room->sellingPrice;
    //             $transaction->totalPrice = $request->input('count') * $room->sellingPrice;
    //             $transaction->save();

    //             if($room->availability < $request->input('count'))
    //             {
    //                 DB::rollBack();
    //                 return response()->json(['message' => 'DB Error', 'errors' => array('Quantity exceed the availability of room, available rooms are '.$room->availability.'.')]);
    //             }
    //             else
    //             {
    //                 $room->availability -= $request->input('count');
    //                 $room->save();
    //             }

    //             TransactionHotelDetail::create([
    //                 'transactionDealsId' => $transactionDeal->id,
    //                 'roomId' => $request->input('roomId'),
    //                 'count' => $request->input('count'),
    //                 'hotelId' => $room->hotelId,
    //             ]);
    //         }
    //         else
    //         {
    //             TransactionTravelPackageDetail::create([
    //                 'transactionDealsId' => $transactionDeal->id,
    //                 'travelPackageId' => $request->input('travelPackageId'),
    //                 'count' => $request->input('count'),
    //             ]);
    //         }

    //         ActionHistory::create([
    //             'userId' => auth()->id(),
    //             'action' => "Add Hotel Room Transaction",
    //             'description' => "Added " . $request->input('transactionNumber') . " in Transactions",
    //         ]);

    //         DB::commit();
    //         return response()->json(['message' => 'Transaction Created!'],200);
    //     }
    //     catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    public function storeTransaction(Request $request)
    {
        try {
            DB::beginTransaction();
            $cart = TransactionStatus::cart();
            $unpaid = TransactionStatus::unpaid();
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $used = TransactionStatus::used();
            $paid = TransactionStatus::paid();
            $earn = TransactionStatus::earn();
            $request['origin'] = 'Admin';
            $request['noOfRooms'] = $request->input('count');

            $bookHotel = $this->bookHotel($request);
            $bookHotel = json_decode($bookHotel->getContent());
            if ($bookHotel->message == 'DB Error') {
                return $bookHotel;
            }
            $transactionId = $bookHotel->transactionId;

            $transaction = Transaction::with('guestInformation')->with('transactionDeal.transactionHotelDetail')->find($transactionId);
            $transactionNumber = $transaction->transactionNumber;

            // save guest information
            $this->confirmBookingRequest->request->add([
                'firstName' => $request->input('firstName'),
                'lastName' => $request->input('lastName'),
                'email' => $request->input('email'),
                'mobileNo' => $request->input('mobileNo'),
                'specialRequest' => $request->input('specialRequest'),
            ]);

            // Save Guest Information
            $guestInformation = $this->saveGuestInformation($this->confirmBookingRequest, $transactionId);
            $guestInformation = json_decode($guestInformation->getContent());
            if ($guestInformation->message == 'Validation Error') {
                return $guestInformation;
            }

            // Save Changes in Hotel Details
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $detail) {
                $room = Room::find($detail->roomId);

                // check if there's enough room availability
                if ($room->availability < $request->input('count')) {
                    DB::rollBack();

                    return response()->json(['message' => 'DB Error', 'errors' => ['Quantity exceed the availability of room, available rooms are ' . $room->availability . '.']]);
                }

                $detail->count = $request->input('count');
                $detail->save();
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Transaction',
                'description' => "Update {$transactionNumber} in Transactions",
            ]);

            // Process each transaction status
            // Cart and Unpaid
            if ($request->input('transactionStatusId') == $cart || $request->input('transactionStatusId') == $unpaid) {
                $transaction->transactionStatusId = $request->input('transactionStatusId');
                $transaction->save();

                DB::commit();

                return response()->json(['message' => 'Transaction Created!'], 200);

                // Paid, Used, Earn
            } elseif ($request->input('transactionStatusId') == $used || $request->input('transactionStatusId') == $paid || $request->input('transactionStatusId') == $earn) {
                $confirmPayment = $this->confirmPayment($request, $transactionId);
                $confirmPayment = json_decode($confirmPayment->getContent());
                if ($confirmPayment->message == 'Error') {
                    return $confirmPayment;
                }

                if ($request->input('paymentMethod') == 'Masaya Points') {
                    $memberMasayaPoint = MemberMasayaPoint::where('userId', $transaction->userId)->first();
                    $memberMasayaPoint->masayaPoints -= $request->input('amountPaid');
                    $memberMasayaPoint->redeemed += $request->input('amountPaid');
                    $memberMasayaPoint->save();
                }

                // Used
                if ($request->input('transactionStatusId') == $used) {
                    $updateBooking = $this->updateBooking($transactionId);
                    $updateBooking = json_decode($updateBooking->getContent());
                    if ($updateBooking->message == 'Error') {
                        return $updateBooking;
                    }

                    // Earn
                } elseif ($request->input('transactionStatusId') == $earn) {
                    $transaction->transactionStatusId = $earn;
                    $transaction->save();

                    $member = MemberMasayaPoint::where('userId', $transaction->userId)->first();
                    if ($member) {
                        $member->masayaPoints += $request->input('accumulatedMasayaPoints');
                        $member->expiresAt = Carbon::now()->addYear();
                        $member->save();
                    } else {
                        MemberMasayaPoint::create([
                            'userId' => $transaction->userId,
                            'masayaPoints' => $transaction->post('accumulatedMasayaPoints'),
                            'expiresAt' => Carbon::now()->addYear(),
                            'redeemed' => 0,
                        ]);
                    }
                }

                DB::commit();

                return response()->json(['message' => 'Transaction Created!'], 200);
            }

            DB::commit();

            return response()->json(['message' => 'Transaction Created!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTransaction(Request $request, $id)
    {
        try {
            $minimum = 0;
            $masayaPoints = 0;

            $transaction = Transaction::with('user')->with('guestInformation')->where('id', $id);
            if ($request->get('type') == 'room') {
                $transaction = $transaction
                    ->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')
                    ->with('transactionDeal.transactionHotelDetail.hotel.cancellation')
                    ->with('transactionDeal.transactionHotelDetail.room.ratePlan')
                    ->first();

                // Safety check for transaction data
                if (!empty($transaction['transactionDeal'][0]['transactionHotelDetail'])) {
                    $roomIds = [];

                    foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $detail) {
                        if (!empty($detail['roomId'])) {
                            $roomIds[] = $detail['roomId'];
                        }
                    }

                    if (!empty($roomIds)) {
                        $minimumResult = Room::whereIn('id', $roomIds)
                            ->select(DB::raw('MIN(availability) as minimum'))
                            ->first();

                        $masayaPointsResult = Room::whereIn('id', $roomIds)
                            ->select(DB::raw('SUM(masayaPoints) as masayaPoints'))
                            ->first();

                        $minimum = $minimumResult->minimum ?? 0;
                        $masayaPoints = ($masayaPointsResult->masayaPoints ?? 0) *
                            ($transaction['transactionDeal'][0]['transactionHotelDetail'][0]['count'] ?? 1);
                    }
                }
            } elseif ($request->get('type') == 'tours') {
                $transaction = $transaction
                    ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage')
                    ->first();

                $minimum = 0;
                $masayaPoints = 0;
            }

            return response()->json([
                'message' => 'success',
                'transaction' => $transaction,
                'minimum' => $minimum,
                'masayaPoints' => $masayaPoints
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function updateTransaction(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $cart = TransactionStatus::cart();
            $unpaid = TransactionStatus::unpaid();
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $used = TransactionStatus::used();
            $paid = TransactionStatus::paid();
            $earn = TransactionStatus::earn();
            $request['origin'] = 'Admin';

            $transaction = Transaction::with('guestInformation')->with('transactionDeal.transactionHotelDetail')->find($id);
            $transactionNumber = $transaction->transactionNumber;

            // save guest information
            $this->confirmBookingRequest->request->add([
                'firstName' => $request->input('firstName'),
                'lastName' => $request->input('lastName'),
                'email' => $request->input('email'),
                'mobileNo' => $request->input('mobileNo'),
                'specialRequest' => $request->input('specialRequest'),
            ]);

            // Save Guest Information
            $guestInformation = $this->saveGuestInformation($this->confirmBookingRequest, $id);
            $guestInformation = json_decode($guestInformation->getContent());
            if ($guestInformation->message == 'Validation Error') {
                return $guestInformation;
            }

            // Save Changes in Hotel Details
            if ($request->input('type') != 'travelPackage' && !empty($transaction['transactionDeal'][0]['transactionHotelDetail'])) {
                foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $detail) {
                    $room = Room::find($detail->roomId);

                    // check if there's enough room availability
                    if ($room->availability < $request->input('count')) {
                        DB::rollBack();

                        return response()->json(['message' => 'DB Error', 'errors' => ['Quantity exceed the availability of room, available rooms are ' . $room->availability . '.']]);
                    }

                    $detail->count = $request->input('count');
                    $detail->save();
                }
            }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Transaction',
                'description' => "Update {$transactionNumber} in Transactions",
            ]);

            // Process each transaction status
            // Cart and Unpaid
            if ($request->input('transactionStatusId') == $cart || $request->input('transactionStatusId') == $unpaid) {
                $transaction->transactionStatusId = $request->input('transactionStatusId');
                $transaction->save();

                DB::commit();

                return response()->json(['message' => 'Transaction Updated!'], 200);

                // Cancelled
            } elseif ($request->input('transactionStatusId') == $cancelled) {
                if ($request->input('type') == 'travelPackage') {
                    $response = $this->cancelTravelPackageTransaction($request, $id, $cancelled);
                } else {
                    $response = $this->cancelHotelBooking($request, $id);
                }

                $responseContent = json_decode($response->getContent());
                if (isset($responseContent->error) || (isset($responseContent->message) && $responseContent->message == 'Error')) {
                    if ($response instanceof \Illuminate\Http\JsonResponse) {
                        return $response;
                    }
                    return response()->json((array)$responseContent, 500);
                }

                DB::commit();

                return response()->json(['message' => 'Transaction Updated!'], 200);

                // Cancelled By Masaya
            } elseif ($request->input('transactionStatusId') == $cancelledByMasaya) {
                if ($request->input('type') == 'travelPackage') {
                    $response = $this->cancelTravelPackageTransaction($request, $id, $cancelledByMasaya);
                } else {
                    $response = $this->cancelTransaction($request, $id); // This handles cancelledByMasaya for hotels
                }

                $responseContent = json_decode($response->getContent());
                if (isset($responseContent->error) || (isset($responseContent->message) && $responseContent->message == 'Error')) {
                    if ($response instanceof \Illuminate\Http\JsonResponse) {
                        return $response;
                    }
                    return response()->json((array)$responseContent, 500);
                }

                DB::commit();

                return response()->json(['message' => 'Transaction Updated!'], 200);

                // Used
            } elseif ($request->input('transactionStatusId') == $used) {
                $updateBooking = $this->updateBooking($id);
                $updateBooking = json_decode($updateBooking->getContent());
                if ($updateBooking->message == 'Error') {
                    return $updateBooking;
                }

                DB::commit();

                return response()->json(['message' => 'Transaction Updated!'], 200);

                // Paid
            } elseif ($request->input('transactionStatusId') == $paid) {
                $confirmPayment = $this->confirmPayment($request, $id);
                $confirmPayment = json_decode($confirmPayment->getContent());
                if ($confirmPayment->message == 'Error') {
                    return $confirmPayment;
                }

                if ($request->input('paymentMethod') == 'Masaya Points') {
                    $memberMasayaPoint = MemberMasayaPoint::where('userId', $transaction->userId)->first();
                    $memberMasayaPoint->masayaPoints -= $request->input('amountPaid');
                    $memberMasayaPoint->redeemed += $request->input('amountPaid');
                    $memberMasayaPoint->save();
                }

                DB::commit();

                return response()->json(['message' => 'Transaction Updated!'], 200);
            } elseif ($request->input('transactionStatusId') == $earn) {
                $transaction->transactionStatusId = $earn;
                $transaction->save();

                $member = MemberMasayaPoint::where('userId', $transaction->userId)->first();
                if ($member) {
                    $member->masayaPoints += $request->input('accumulatedMasayaPoints');
                    $member->expiresAt = Carbon::now()->addYear();
                    $member->save();
                } else {
                    MemberMasayaPoint::create([
                        'userId' => $transaction->userId,
                        'masayaPoints' => $transaction->post('accumulatedMasayaPoints'),
                        'expiresAt' => Carbon::now()->addYear(),
                        'redeemed' => 0,
                    ]);
                }
                DB::commit();

                return response()->json(['message' => 'Transaction Updated!'], 200);
            }

            DB::commit();

            return response()->json(['message' => 'Transaction Updated!'], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancelTravelPackageTransaction(Request $request, $id, $statusId)
    {
        try {
            DB::beginTransaction();

            $transaction = Transaction::find($id);
            $transaction->transactionStatusId = $statusId;
            $transaction->cancelledDate = $request->input('cancelledDate') ?? date('Y-m-d');
            $transaction->reasonForCancellation = $request->input('reasonForCancellation') ?? 'Cancelled by Masaya Team';
            $transaction->save();

            TransactionTravelPackageDetail::whereHas('transactionDeal', function ($query) use ($id) {
                $query->where('transactionId', $id);
            })->update([
                'transactionStatusId' => $statusId,
            ]);

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Cancelled Transaction',
                'description' => "Cancelled {$transaction->transactionNumber} in Transactions",
            ]);

            DB::commit();

            return response()->json(['message' => 'Transaction Cancelled!', 'transactionId' => $id], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateRoomTransaction(TransactionRequest $request, $id)
    {
        try {
            $transaction = Transaction::find($id);
            $transaction->userId = $request->input('userId');
            $transaction->paymentReferenceNo = $request->input('paymentReferenceNo');
            $transaction->orderDate = $request->input('orderDate');
            $transaction->paymentStatus = $request->input('paymentStatus');
            $transaction->save();

            $transactionDeal = TransactionDeal::where('transactionId', $id)->first();
            $transactionHotelDetails = TransactionHotelDetail::where('transactionDealsId', $transactionDeal->id)->first();
            $transactionHotelDetails->roomId = $request->input('roomId');
            $transactionHotelDetails->count = $request->input('count');
            $transactionHotelDetails->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Transaction',
                'description' => "Update {$transaction->transactionNumber} in Transactions",
            ]);

            return response()->json(['message' => 'Transaction Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteTransaction($id)
    {
        try {
            $transaction = Transaction::find($id);

            if (! $transaction) {
                return response()->json(['error' => 'Transaction not found!'], 404);
            }

            $transactionNumber = $transaction->transactionNumber;

            $transaction->delete();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Delete Transaction',
                'description' => "Deleted {$transactionNumber} in Transactions",
            ]);

            return response()->json(['message' => 'Transaction Deleted!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancelTransaction(Request $request, $id)
    {
        try {
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $transaction = Transaction::with('user')->with('guestInformation')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->find($id);

            // update room availability count
            $dates = [];
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
                array_push($dates, $transactionHotelDetail['room']['date']);
                $roomType = $transactionHotelDetail['room']['roomType']['type'];
                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $totalAvailability = $room->availability + $transactionHotelDetail['count'];
                // $room->availability -= $transactionHotelDetail['count'];
                // $room->save();

                // update room availability count
                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                    ->update(['availability' => $totalAvailability]);

                $checkIn = $transactionHotelDetail['checkIn'];
                $checkOut = $transactionHotelDetail['checkOut'];
                $count = $transactionHotelDetail['count'];
                $hotelName = $transactionHotelDetail['hotel']['hotelName'];
                $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
                $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
                $location = $transactionHotelDetail['hotel']['address'] . ' ' . $transactionHotelDetail['hotel']['city'] . ', ' . $transactionHotelDetail['hotel']['country'];
                $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            }

            if ($cancellation) {
                $daysToCancel = $cancellation->daysToCancel;
                $cancellationFee = $cancellation->cancellationFee;
                if ($cancellationFee > 0) {
                    $cancellationCost = $transaction->amountPaid * ($cancellationFee / 100);
                } else {
                    $cancellationCost = 0;
                }
                $policy = $cancellation->policy;
            } else {
                $daysToCancel = 0;
                $cancellationFee = 0;
                $cancellationCost = 0;
                $policy = 'No Cancellation Policy';
            }
            $cancelUntil = date('F j, Y', strtotime('-' . $daysToCancel . 'days ' . $checkIn));

            $transaction->transactionStatusId = $cancelledByMasaya;
            $transaction->cancelledDate = $request->input('cancelledDate') == null ? date('Y-m-d') : $request->input('cancelledDate');
            $transaction->reasonForCancellation = $request->input('reasonForCancellation') == null ? 'Cancelled by Masaya Team' : $request->input('reasonForCancellation');
            $transaction->save();

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])) . ' to ' . date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            $guestInformation = $transaction['guestInformation'][0];
            $details = [
                'subject' => '[TEST BOOKING ONLY] Masaya Trip: Cancelled Booking - ' . $transaction['transactionNumber'],
                'firstName' => $guestInformation['firstName'],
                'lastName' => $guestInformation['lastName'],
                'email' => $guestInformation['email'],
                'mobileNo' => $guestInformation['mobileNo'],
                'roomType' => $roomType,
                'hotelName' => $hotelName,
                'user' => $transaction['user']['firstName'] . ' ' . $transaction['user']['lastName'],
                'dates' => $stayDate,
                'transactionNumber' => $transaction['transactionNumber'],
                'cancelUntil' => $cancelUntil,
                'checkIn' => date('D, F j, Y', strtotime($checkIn)),
                'checkOut' => date('D, F j, Y', strtotime($checkOut)),
                'checkInTime' => date('g:i A', strtotime($hotelCheckIn)),
                'checkOutTime' => date('g:i A', strtotime($hotelCheckOut)),
                'reservation' => count($dates) . ' night(s), ' . $count . ' room(s)',
                'ratePlan' => $room['ratePlan']['inclusion'],
                'location' => $location,
                'amountPaid' => $transaction->currency . ' ' . number_format($transaction->amountPaid),
                'referenceNo' => $transaction->paymentReferenceNo,
                'paymentMethod' => $transaction->paymentMethod,
                'cancellationFee' => $cancellationFee,
                'currency' => $transaction->currency,
                'cancellationCost' => $cancellationCost,
                'policy' => $policy,
                'reasonForCancellation' => $transaction['reasonForCancellation'],
            ];

            $hotelEmail = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['email'];
            $customerEmail = $transaction['user']['email'];

            // from edit transaction
            if ($request->input('origin') != null && $request->input('origin') == 'Admin') {
                if ($request->input('isEmailEnabled') != null && $request->input('isEmailEnabled') == 1) {
                    Mail::to($hotelEmail)->send(new AdminCancellation($details));
                    Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new AdminCustomerCancellation($details));
                }
                // from button
            } else {
                Mail::to($hotelEmail)->send(new AdminCancellation($details));
                Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new AdminCustomerCancellation($details));
            }

            return response()->json(['message' => 'Transaction Cancelled!', 'transactionId' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewTransaction()
    {
        try {
            $transactions = Transaction::with('user')->with('transactionStatus')->get();
            $transactionTotalCount = $transactions->count();
            $transactionNewCount = Transaction::where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->where('created_at', '<=', date('Y-m-d 23:59:59'))->count();

            $transactionMonthlyTotalCount = [];
            $transactionMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for ($i = 1; $i <= $currentMonth; $i++) {
                $indexPadded = sprintf('%02d', $i);
                $transactionMonthlyNewCount[$i - 1] = Transaction::whereYear('created_at', date('Y'))->whereMonth('created_at', $indexPadded)->count();
                $transactionMonthlyTotalCount[$i - 1] = Transaction::where('created_at', '<=', date('Y-' . $indexPadded . '-t'))->count();
                $months[$i - 1] = date('M', mktime(0, 0, 0, $indexPadded, 10));
            }

            $paidStatus = TransactionStatus::paid();
            $unpaidStatus = TransactionStatus::unpaid();
            $cartStatus = TransactionStatus::cart();
            $cancelledStatus = TransactionStatus::cancelled();
            $likedStatus = TransactionStatus::liked();
            $transactionStatus = TransactionStatus::all();
            foreach ($transactionStatus as $status) {
                $noOfTransactions = Transaction::where('transactionStatusId', $status->id)->get()->count();
                $transactionPercentage = $transactionTotalCount > 0 ? $noOfTransactions / $transactionTotalCount * 100 : 0;

                if ($status->id == $paidStatus) {
                    $paidTransactions = $noOfTransactions;
                    $paidPercentage = $transactionPercentage;
                } elseif ($status->id == $unpaidStatus) {
                    $unpaidTransactions = $noOfTransactions;
                    $unpaidPercentage = $transactionPercentage;
                } elseif ($status->id == $cartStatus) {
                    $cartTransactions = $noOfTransactions;
                    $cartPercentage = $transactionPercentage;
                } elseif ($status->id == $cancelledStatus) {
                    $cancelledTransactions = $noOfTransactions;
                    $cancelledPercentage = $transactionPercentage;
                } elseif ($status->id == $likedStatus) {
                    $likedTransactions = $noOfTransactions;
                    $likedPercentage = $transactionPercentage;
                }
            }

            // $paidTransactions = Transaction::where('transactionStatusId', $paidStatus)->get()->count();
            // $paidPercentage = $transactionTotalCount > 0 ? $paidTransactions / $transactionTotalCount * 100 : 0;

            // $unpaidTransactions = Transaction::where('transactionStatusId', $unpaidStatus)->get()->count();
            // $unpaidPercentage = $transactionTotalCount > 0 ? $unpaidTransactions / $transactionTotalCount * 100 : 0;

            // $cartTransactions = Transaction::where('transactionStatusId', $cartStatus)->get()->count();
            // $cartPercentage = $transactionTotalCount > 0 ? $cartTransactions / $transactionTotalCount * 100 : 0;

            // $cancelledTransactions = Transaction::where('transactionStatusId', $cancelledStatus)->get()->count();
            // $cancelledPercentage = $transactionTotalCount > 0 ? $cancelledTransactions / $transactionTotalCount * 100 : 0;

            // $likedTransactions = Transaction::where('transactionStatusId', $likedStatus)->get()->count();
            // $likedPercentage = $transactionTotalCount > 0 ? $likedTransactions / $transactionTotalCount * 100 : 0;

            return response()->json([
                'message' => 'success',
                'transactionTotalCount' => $transactionTotalCount,
                'transactionNewCount' => $transactionNewCount,
                'transactionMonthlyTotalCount' => $transactionMonthlyTotalCount,
                'transactionMonthlyNewCount' => $transactionMonthlyNewCount,
                'months' => $months,
                'paidTransactions' => $paidTransactions,
                'unpaidTransactions' => $unpaidTransactions,
                'cartTransactions' => $cartTransactions,
                'cancelledTransactions' => $cancelledTransactions,
                'likedTransactions' => $likedTransactions,
                'transactions' => $transactions,
                'paidPercentage' => round($paidPercentage),
                'unpaidPercentage' => round($unpaidPercentage),
                'cartPercentage' => round($cartPercentage),
                'cancelledPercentage' => round($cancelledPercentage),
                'likedPercentage' => round($likedPercentage),
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function overviewTransactionByHotel($id)
    {
        try {
            $transactions = Transaction::with('user')->with('transactionStatus')->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($query) use ($id) {
                $query->where('id', $id);
            })->get();
            $transactionTotalCount = $transactions->count();
            $transactionNewCount = Transaction::where('created_at', '>=', date('Y-m-d 00:00:00'))
                ->where('created_at', '<=', date('Y-m-d 23:59:59'))->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($query) use ($id) {
                    $query->where('id', $id);
                })->count();

            $transactionMonthlyTotalCount = [];
            $transactionMonthlyNewCount = [];

            $currentMonth = date('n');
            $months = [];

            for ($i = 1; $i <= $currentMonth; $i++) {
                $indexPadded = sprintf('%02d', $i);
                $transactionMonthlyNewCount[$i - 1] = Transaction::whereYear('created_at', date('Y'))->whereMonth('created_at', $indexPadded)->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($query) use ($id) {
                    $query->where('id', $id);
                })->count();
                $transactionMonthlyTotalCount[$i - 1] = Transaction::where('created_at', '<=', date('Y-' . $indexPadded . '-t'))->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($query) use ($id) {
                    $query->where('id', $id);
                })->count();
                $months[$i - 1] = date('M', mktime(0, 0, 0, $indexPadded, 10));
            }

            $paidStatus = TransactionStatus::paid();
            $unpaidStatus = TransactionStatus::unpaid();
            $paidTransactions = Transaction::where('transactionStatusId', $paidStatus)->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($query) use ($id) {
                $query->where('id', $id);
            })->get()->count();
            $paidPercentage = $transactionTotalCount > 0 ? $paidTransactions / $transactionTotalCount * 100 : 0;

            $unpaidTransactions = Transaction::where('transactionStatusId', $unpaidStatus)->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($query) use ($id) {
                $query->where('id', $id);
            })->get()->count();
            $unpaidPercentage = $transactionTotalCount > 0 ? $unpaidTransactions / $transactionTotalCount * 100 : 0;

            $paidStatus = TransactionStatus::paid();
            $unpaidStatus = TransactionStatus::unpaid();
            $cartStatus = TransactionStatus::cart();
            $cancelledStatus = TransactionStatus::cancelled();
            $likedStatus = TransactionStatus::liked();
            $transactionStatus = TransactionStatus::all();
            foreach ($transactionStatus as $status) {
                $noOfTransactions = Transaction::where('transactionStatusId', $status->id)->whereHas('transactionDeal.transactionHotelDetail.room.roomType.hotel', function ($query) use ($id) {
                    $query->where('id', $id);
                })->get()->count();
                $transactionPercentage = $transactionTotalCount > 0 ? $noOfTransactions / $transactionTotalCount * 100 : 0;

                if ($status->id == $paidStatus) {
                    $paidTransactions = $noOfTransactions;
                    $paidPercentage = $transactionPercentage;
                } elseif ($status->id == $unpaidStatus) {
                    $unpaidTransactions = $noOfTransactions;
                    $unpaidPercentage = $transactionPercentage;
                } elseif ($status->id == $cartStatus) {
                    $cartTransactions = $noOfTransactions;
                    $cartPercentage = $transactionPercentage;
                } elseif ($status->id == $cancelledStatus) {
                    $cancelledTransactions = $noOfTransactions;
                    $cancelledPercentage = $transactionPercentage;
                } elseif ($status->id == $likedStatus) {
                    $likedTransactions = $noOfTransactions;
                    $likedPercentage = $transactionPercentage;
                }
            }

            return response()->json([
                'message' => 'success',
                'transactionTotalCount' => $transactionTotalCount,
                'transactionNewCount' => $transactionNewCount,
                'transactionMonthlyTotalCount' => $transactionMonthlyTotalCount,
                'transactionMonthlyNewCount' => $transactionMonthlyNewCount,
                'months' => $months,
                'paidTransactions' => $paidTransactions,
                'unpaidTransactions' => $unpaidTransactions,
                'cartTransactions' => $cartTransactions,
                'cancelledTransactions' => $cancelledTransactions,
                'likedTransactions' => $likedTransactions,
                'transactions' => $transactions,
                'paidPercentage' => round($paidPercentage),
                'unpaidPercentage' => round($unpaidPercentage),
                'cartPercentage' => round($cartPercentage),
                'cancelledPercentage' => round($cancelledPercentage),
                'likedPercentage' => round($likedPercentage),
            ], 200);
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

    public function getSuccessfulBookings($customerId)
    {
        try {
            $paid = TransactionStatus::paid();
            $transactions = Transaction::with('transactionDeal.transactionHotelDetail.room.hotel')->where('userId', $customerId)->where('transactionStatusId', $paid)->get();

            return response()->json(['transactions' => $transactions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getCancelledBookings($customerId)
    {
        try {
            $cancelled = TransactionStatus::cancelled();
            $transactions = Transaction::with('transactionDeal.transactionHotelDetail.room.hotel')->where('userId', $customerId)->where('transactionStatusId', $cancelled)->get();

            return response()->json(['transactions' => $transactions], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getAllBookings($customerId)
    {
        try {
            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $earn = TransactionStatus::earn();
            $status = [$paid, $used, $earn, $cancelled, $cancelledByMasaya];
            $transactions = Transaction::with('transactionDeal.transactionHotelDetail.room.hotel.cancellation')
                ->with('transactionDeal.transactionHotelDetail.room.roomType.roomImage', function ($query) {
                    $query->orderBy('isPrimary', 'DESC');
                })
                ->where('userId', $customerId)
                ->where(function ($query) use ($status) {
                    $query->whereIn('transactionStatusId', $status);
                })
                ->get()->sortByDesc('created_at');

            return response()->json(['transactions' => $transactions, 'paid' => $paid, 'used' => $used, 'cancelled' => $cancelled, 'cancelledByMasaya' => $cancelledByMasaya, 'earn' => $earn], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function bookHotel(Request $request)
    {
        try {

            DB::beginTransaction();
            $addToCart = TransactionStatus::cart();
            $transaction = new Transaction([
                'userId' => $request->input('userId'),
                // 'transactionNumber' => $this->generateTransactionNo(),
                'transactionStatusId' => $addToCart,
                'addedToCart' => date('Y-m-d'),
            ]);
            $transaction->save();

            $transactionTypeId = TransactionType::where('transactionType', 'Hotel')->first()->id;
            $transactionDeal = new TransactionDeal([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);
            $transactionDeal->save();

            for ($x = 0; $x < count($request->input('rooms')); $x++) {
                $room = Room::find($request->input('rooms')[$x]);
                $transaction->unitPrice = $request->input('subtotal');
                $transaction->totalPrice = $request->input('totalPrice');
                $transaction->save();

                if ($room->availability < $request->input('noOfRooms')) {
                    DB::rollBack();

                    return response()->json(['message' => 'DB Error', 'errors' => ['availability' => ['Quantity exceed the availability of room for the selected date(s), available rooms are ' . $room->availability . '.']]]);
                }

                TransactionHotelDetail::create([
                    'transactionDealsId' => $transactionDeal->id,
                    'roomId' => $request->input('rooms')[$x],
                    'count' => $request->input('noOfRooms'),
                    'hotelId' => $room->hotelId,
                    'checkIn' => $request->input('checkIn'),
                    'checkOut' => $request->input('checkOut'),
                ]);

                TransactionActionHistory::create([
                    'transactionId' => $transaction->id,
                    'userId' => Auth::id(),
                    'action' => 'Added to Cart',
                    'description' => 'Hotel Room has been added to cart',
                ]);
            }

            DB::commit();

            return response()->json(['message' => 'Successfully Booked!', 'transactionId' => $transaction->id], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getTransactionHotelDetails($id)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($id);

            $masayaPoints = 0;
            $nights = 0;
            $roomIds = [];
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
                $nights += 1;
                $masayaPoints += $transactionHotelDetail['room']['masayaPoints'] * $transactionHotelDetail['count'];
                $noOfRooms = $transactionHotelDetail['count'];
                array_push($roomIds, $transactionHotelDetail['room']['id']);
            }

            $hotelId = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['id'];
            $roomId = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['room']['id'];

            $room = Room::with('ratePlan.inclusion.amenity')->with('roomType.roomImage')->find($roomId);
            $hotel = Hotel::with('cancellation')->with('hotelFacility.facility.category')->with('hotelImage', function ($query) {
                $query->orderBy('isPrimary', 'ASC');
            })->find($hotelId);

            // Take the first contact number of all
            $contactNumber = $hotel['contactNumber'];
            $contactNumber = strtok($contactNumber, '/');
            $hotel['contactNumber'] = $contactNumber;

            return response()->json([
                'message' => 'success',
                'transaction' => $transaction,
                'masayaPoints' => $masayaPoints,
                'nights' => $nights,
                'noOfRooms' => $noOfRooms,
                'hotel' => $hotel,
                'room' => $room,
                'roomIds' => $roomIds,
                'roomTypeId' => $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['room']['roomTypeId']
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function saveGuestInformation(ConfirmBookingRequest $request, $id)
    {
        try {

            DB::beginTransaction();
            $transaction = Transaction::with('user')->with('guestInformation')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->find($id);
            $transaction->specialRequest = $request->input('specialRequest');
            $transaction->save();
            $mobileNo = $request->input('countryCode') . '' . $request->input('mobileNo');

            // check if we have enough rooms
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $detail) {
                $room = Room::find($detail['roomId']);
                if ($room->availability < $detail->count) {
                    DB::rollBack();

                    return response()->json(['message' => 'Validation Error', 'errors' => ['availability' => ['Quantity exceed the availability of room for the selected date(s), available rooms are ' . $room->availability . '.']]]);
                }
            }

            if (count($transaction['guestInformation']) > 0) {
                $transaction->guestInformation[0]->firstName = $request->input('firstName');
                $transaction->guestInformation[0]->lastName = $request->input('lastName');
                $transaction->guestInformation[0]->mobileNo = $mobileNo;
                $transaction->guestInformation[0]->email = $request->input('email');
                $transaction->guestInformation[0]->save();
            } else {
                // save guest information
                GuestInformation::create([
                    'transactionId' => $id,
                    'firstName' => $request->input('firstName'),
                    'lastName' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'mobileNo' => $mobileNo,
                ]);
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Save Guest Information',
                'description' => 'Guest Information has been saved.',
            ]);

            DB::commit();

            return response()->json(['message' => 'Saved Guest Information!', 'transaction' => $transaction], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function confirmPayment(Request $request, $id)
    {
        try {

            DB::beginTransaction();

            // save transaction
            $paid = TransactionStatus::paid();
            $transaction = Transaction::with('user')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($id);

            // check if transaction has been paid - using this to validate that action has been made (nagdodoble kasi if the customer click redirect payment from paymaya)
            if ($transaction->transactionStatusId == $paid) {
                DB::rollBack();

                return response()->json(['message' => 'Successfully Booked!', 'transaction' => $transaction], 200);
            }

            // only if transaction has no existing transaction number
            if ($transaction->transactionNumber == null) {
                $transactionNumber = $this->generateTransactionNo()->original;
                $transaction->transactionNumber = $transactionNumber;
            } else {
                $transactionNumber = $transaction->transactionNumber;
            }

            // update room availability count
            $dates = [];
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
                $roomType = $transactionHotelDetail['room']['roomType']['type'];
                array_push($dates, $transactionHotelDetail['room']['date']);

                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $remainingAvailability = $room->availability - $transactionHotelDetail['count'];
                // $room->availability -= $transactionHotelDetail['count'];
                // $room->save();

                // update room availability count
                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                    ->update(['availability' => $remainingAvailability]);

                $checkIn = $transactionHotelDetail['checkIn'];
                $checkOut = $transactionHotelDetail['checkOut'];
                $count = $transactionHotelDetail['count'];
                $hotelName = $transactionHotelDetail['hotel']['hotelName'];
                $hotelNo = $transactionHotelDetail['hotel']['contactNumber'];
                $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
                $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
                $location = $transactionHotelDetail['hotel']['address'] . ' ' . $transactionHotelDetail['hotel']['city'] . ', ' . $transactionHotelDetail['hotel']['country'];
                $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            }

            if ($cancellation) {
                $daysToCancel = $cancellation->daysToCancel;
                $cancellationFee = $cancellation->cancellationFee;
                $policy = $cancellation->policy;

                if ($cancellation->cancellationFee > 0) {
                    $cancellationCost = $request->input('amountPaid') * ($cancellationFee / 100);
                } else {
                    $cancellationCost = 0;
                }
            } else {
                $daysToCancel = 0;
                $cancellationFee = 0;
                $cancellationCost = 0;
                $policy = 'No Cancellation Policy';
            }
            $cancelUntil = date('F j, Y', strtotime('-' . $daysToCancel . 'days ' . $checkIn));

            $transaction->transactionStatusId = $paid;
            $transaction->orderDate = $request->input('orderDate') == null ? date('Y-m-d') : $request->input('orderDate');
            $transaction->paymentMethod = $request->input('paymentMethod');
            $transaction->paymentReferenceNo = $request->input('paymentReferenceNo');
            $transaction->amountPaid = $request->input('amountPaid');
            $transaction->currency = $request->input('currency');
            $transaction->save();

            // Deduct Masaya Points from Member
            //    if($request->input('paymentMethod') == 'Masaya Points')
            //    {
            //         $member = MemberMasayaPoint::where('userId', $transaction->userId)->first();
            //         $member->masayaPoints -= $request->input('amountPaid');
            //         $member->redeemed += $request->input('amountPaid');
            //         $member->save();
            //    }

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])) . ' to ' . date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            $guestInformation = $transaction['guestInformation'][0];
            $hotelEmail = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['email'];
            $customerEmail = $transaction['user']['email'];
            $details = [
                'subject' => '[TEST BOOKING ONLY] Masaya Trip: Confirmed Booking - ' . $transactionNumber,
                'firstName' => $guestInformation['firstName'],
                'lastName' => $guestInformation['lastName'],
                'email' => $guestInformation['email'],
                'mobileNo' => $guestInformation['mobileNo'],
                'roomType' => $roomType,
                'hotelName' => $hotelName,
                'hotelNo' => $hotelNo,
                'hotelEmail' => $hotelEmail,
                'user' => $transaction['user']['firstName'] . ' ' . $transaction['user']['lastName'],
                'dates' => $stayDate,
                'transactionNumber' => $transactionNumber,
                'cancelUntil' => $cancelUntil,
                'checkIn' => date('D, F j, Y', strtotime($checkIn)),
                'checkOut' => date('D, F j, Y', strtotime($checkOut)),
                'checkInTime' => date('g:i A', strtotime($hotelCheckIn)),
                'checkOutTime' => date('g:i A', strtotime($hotelCheckOut)),
                'reservation' => count($dates) . ' night(s), ' . $count . ' room(s)',
                'ratePlan' => $room['ratePlan']['inclusion'],
                'location' => $location,
                'amountPaid' => $transaction->currency . ' ' . number_format($transaction->amountPaid),
                'referenceNo' => $transaction->paymentReferenceNo,
                'paymentMethod' => $transaction->paymentMethod,
                'cancellationFee' => $cancellationFee,
                'currency' => $transaction->currency,
                'cancellationCost' => $cancellationCost,
                'policy' => $policy,
                'cancellationLink' => env('APP_URL') . '/bookingDetail/' . Crypt::encryptString($id),
                'specialRequest' => $transaction->specialRequest,
            ];

            $emailData = [
                // Guest / customer
                'first_name'         => $transaction->user->firstName,
                'last_name'          => $transaction->user->lastName,
                'customer_name'      => $transaction->user->firstName . ' ' . $transaction->user->lastName,
                'customer_email'     => $transaction->user->email,
                'customer_phone'     => $transaction->user->mobileNumber,

                // Hotel & room
                'hotel_name'         => $hotelName,              // e.g. "Masaya Hotel"
                'hotel_location'     => $location,               // full address string
                'hotel_phone'        => $hotelNo,
                'hotel_email'        => $hotelEmail,
                'room_type'          => $roomType,               // e.g. "Deluxe Room"
                'inclusions'         => $room['ratePlan']['inclusion'] ?? '',

                // Booking / stay info
                'booking_number'     => $transaction->transactionNumber,
                'transaction_id'     => $transaction->transactionNumber,
                'transaction_number' => $transaction->transactionNumber,
                'check_in_date'      => date('D, F j, Y', strtotime($checkIn)),
                'check_out_date'     => date('D, F j, Y', strtotime($checkOut)),
                'check_in_time'      => date('g:i A', strtotime($hotelCheckIn)),
                'check_out_time'     => date('g:i A', strtotime($hotelCheckOut)),
                'reservation_summary' => count($dates) . ' night(s), ' . $count . ' room(s)',

                // Payment
                'currency'           => $transaction->currency,                      // e.g. "PHP"
                'amount_paid'        => number_format($transaction->amountPaid, 2), // e.g. "6424.00"
                'payment_method'     => $transaction->paymentMethod,                // e.g. "Credit Card"
                'payment_reference_no' => $transaction->paymentReferenceNo,

                // Cancellation
                'cancellation_fee'   => $cancellationFee,
                'cancellation_cost'  => $cancellationCost,
                'cancellation_policy' => $policy,
                'cancellation_link'  => url('/bookings/detail' . Crypt::encryptString($transaction->id)),
                'CancellationPolicyURL'  => url('/bookings/detail' . Crypt::encryptString($transaction->id)),
                'cancellation_policy_url'  => url('/bookings/detail' . Crypt::encryptString($transaction->id)),
                // Other
                'special_request'    => $transaction->specialRequest,
            ];

            // from admin
            if ($request->input('origin') != null && $request->input('origin') == 'Admin') {
                if ($request->input('isEmailEnabled') != null && $request->input('isEmailEnabled') == 1) {
                    Mail::to($hotelEmail)->send(new HotelConfirmation($details));
                    Mail::to([$customerEmail, $guestInformation['email']])->send(new CustomerConfirmation($details));
                }
            } else {
                Mail::to($hotelEmail)->send(new HotelConfirmation($details));
                Mail::to([$customerEmail, $guestInformation['email']])->send(new CustomerConfirmation($details));

                // Mail::to(auth()->user()->email)->send(
                //             new DynamicEmail('hotel-confirmation', $emailData, $transaction->user)
                //         );
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Confirmed Hotel Booking',
                'description' => $transaction->transactionNumber . ' booking has been confirmed.',
            ]);

            DB::commit();

            return response()->json(['message' => 'Successfully Booked!', 'transaction' => $transaction], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function saveReferenceNo(Request $request, $id)
    {
        try {
            $transaction = Transaction::find($id);
            $transaction->paymentReferenceNo = $request->input('paymentReferenceNo');
            $transaction->save();

            return response()->json(['message' => 'Save Reference No!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function transactionDetails($id)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionHotelDetail')->find($id);

            return response()->json(['transaction' => $transaction], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function checkAvailability($id)
    {
        try {
            $transaction = Transaction::with('transactionDeal.transactionHotelDetail.room')->find($id);

            // check if we have enough rooms
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $detail) {
                $room = Room::find($detail['roomId']);
                if ($room->availability < $detail->count) {
                    DB::rollBack();

                    return response()->json(['message' => 'Validation Error', 'errors' => ['availability' => ['Quantity exceed the availability of room for the selected date(s), available rooms are ' . $room->availability . '.']]]);
                }
            }

            return response()->json(['message' => 'success', 'transaction' => $transaction], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancelHotelBooking(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            // save transaction
            $cancelled = TransactionStatus::cancelled();
            $transaction = Transaction::with('user')->with('guestInformation')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->find($id);

            // update room availability count
            $dates = [];
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
                array_push($dates, $transactionHotelDetail['room']['date']);
                $roomType = $transactionHotelDetail['room']['roomType']['type'];
                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $totalAvailability = $room->availability + $transactionHotelDetail['count'];
                // $room->availability -= $transactionHotelDetail['count'];
                // $room->save();

                // update room availability count
                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                    ->update(['availability' => $totalAvailability]);

                $checkIn = $transactionHotelDetail['checkIn'];
                $checkOut = $transactionHotelDetail['checkOut'];
                $count = $transactionHotelDetail['count'];
                $hotelName = $transactionHotelDetail['hotel']['hotelName'];
                $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
                $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
                $location = $transactionHotelDetail['hotel']['address'] . ' ' . $transactionHotelDetail['hotel']['city'] . ', ' . $transactionHotelDetail['hotel']['country'];
                $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            }

            if ($cancellation) {
                $daysToCancel = $cancellation->daysToCancel;
                $cancellationFee = $cancellation->cancellationFee;
                if ($cancellationFee > 0) {
                    $cancellationCost = $transaction->amountPaid * ($cancellationFee / 100);
                } else {
                    $cancellationCost = 0;
                }
                $policy = $cancellation->policy;
            } else {
                $daysToCancel = 0;
                $cancellationFee = 0;
                $cancellationCost = 0;
                $policy = 'No Cancellation Policy';
            }
            $cancelUntil = date('F j, Y', strtotime('-' . $daysToCancel . 'days ' . $checkIn));

            $transaction->transactionStatusId = $cancelled;
            $transaction->cancelledDate = date('Y-m-d');
            $transaction->reasonForCancellation = $request->input('reasonForCancellation');
            $transaction->save();

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])) . ' to ' . date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            // Here goes the refund system
            $validated = ['out_trade_no' => '', 'refund_amount' => '', 'refund_reason' => ''];
            try {
                $response = Alipay::gateway()
                    ->setMethod('alipay.trade.refund')
                    ->setBizContent([
                        'out_trade_no' => $validated['out_trade_no'],
                        'refund_amount' => $validated['refund_amount'],
                        'refund_reason' => $validated['refund_reason'] ?? 'No reason provided',
                    ])
                    ->send();

                $responseContent = $response->getData();
                if ($responseContent['alipay_trade_refund_response']['code'] == '10000') {
                    // Refund successful
                    return response()->json([
                        'message' => 'Refund processed successfully.',
                        'data' => $responseContent['alipay_trade_refund_response'],
                    ]);
                } else {
                    // Refund failed
                    return response()->json([
                        'message' => 'Refund failed',
                        'error' => $responseContent['alipay_trade_refund_response']['sub_msg'],
                    ], 400);
                }
            } catch (\Exception $e) {
                // Handle exception
                return response()->json([
                    'message' => 'An error occurred while processing the refund.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            $guestInformation = $transaction['guestInformation'][0];
            $details = [
                'subject' => '[TEST BOOKING ONLY] Masaya Trip: Cancelled Booking - ' . $transaction['transactionNumber'],
                'firstName' => $guestInformation['firstName'],
                'lastName' => $guestInformation['lastName'],
                'email' => $guestInformation['email'],
                'mobileNo' => $guestInformation['mobileNo'],
                'roomType' => $roomType,
                'hotelName' => $hotelName,
                'user' => $transaction['user']['firstName'] . ' ' . $transaction['user']['lastName'],
                'dates' => $stayDate,
                'transactionNumber' => $transaction['transactionNumber'],
                'cancelUntil' => $cancelUntil,
                'checkIn' => date('D, F j, Y', strtotime($checkIn)),
                'checkOut' => date('D, F j, Y', strtotime($checkOut)),
                'checkInTime' => date('g:i A', strtotime($hotelCheckIn)),
                'checkOutTime' => date('g:i A', strtotime($hotelCheckOut)),
                'reservation' => count($dates) . ' night(s), ' . $count . ' room(s)',
                'ratePlan' => $room['ratePlan']['inclusion'],
                'location' => $location,
                'amountPaid' => $transaction->currency . ' ' . number_format($transaction->amountPaid),
                'referenceNo' => $transaction->paymentReferenceNo,
                'paymentMethod' => $transaction->paymentMethod,
                'cancellationFee' => $cancellationFee,
                'currency' => $transaction->currency,
                'cancellationCost' => $cancellationCost,
                'policy' => $policy,
                'reasonForCancellation' => $transaction['reasonForCancellation'],
            ];

            $hotelEmail = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['email'];
            $customerEmail = $transaction['user']['email'];
            if ($request->input('origin') != null && $request->input('origin') == 'Admin') {
                Mail::to($hotelEmail)->send(new AdminCancellation($details));
                Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new AdminCustomerCancellation($details));
            } else {
                Mail::to($hotelEmail)->send(new HotelCancellation($details));
                Mail::to([$customerEmail, $transaction['guestInformation'][0]['email']])->send(new CustomerCancellation($details));
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Customer Cancelled a Hotel Booking',
                'description' => $transaction->transactionNumber . ' booking has been cancelled by customer.',
            ]);

            DB::commit();

            return response()->json(['message' => 'Successfully Cancelled!', 'transaction' => $transaction], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function reviewHotelBooking($id)
    {
        try {
            $transaction = Transaction::find($id);
            $transaction->hasReview = 1;
            $transaction->save();

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Sent a Review',
                'description' => $transaction->transactionNumber . ' has been reviewed by guest.',
            ]);

            return response()->json(['message' => 'Review Recorded!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHotelBookingsForToday($id)
    {
        try {
            $paid = TransactionStatus::paid();
            $bookings = TransactionHotelDetail::with('room.roomType')
                ->with('room.ratePlan')
                ->with('transactionDeal.transaction.guestInformation')
                ->with('transactionDeal.transaction.user')
                ->whereHas('room', function ($query) {
                    $query->where('date', date('Y-m-d'));
                })
                ->whereHas('transactionDeal.transaction', function ($query) use ($paid) {
                    $query->where('transactionStatusId', $paid);
                })
                ->where('hotelId', $id)
                ->groupBy('transactionDealsId')
                ->get();
            $dates = [];
            for ($x = 0; $x < count($bookings); $x++) {
                $dates[$x] = [];
                $transactionHotelDetail = TransactionHotelDetail::where('transactionDealsId', $bookings[$x]['transactionDealsId'])->with('room')->get();
                foreach ($transactionHotelDetail as $detail) {
                    array_push($dates[$x], $detail['room']['date']);
                }
            }

            return response()->json(['message' => 'success', 'bookings' => $bookings, 'dates' => $dates], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateBooking($id)
    {
        try {
            $masayaServices = new MasayaServices;
            $used = TransactionStatus::used();

            // Check if the status exists
            if (!$used) {
                return response()->json(['error' => 'Transaction status "Used" not found in database'], 500);
            }

            $transaction = Transaction::find($id);

            // Check if transaction exists
            if (!$transaction) {
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            // $masayaPoints = floor($transaction->totalPrice / 50);
            if ($transaction->paymentMethod != 'Masaya Points') {
                $currency = $transaction->currency == 'EP' ? 'PHP' : $transaction->currency;

                $masayaPoints = $masayaServices->convertToUsd($currency, $transaction->totalPrice);
                $transaction->accumulatedMasayaPoints = $masayaPoints;
            }
            $transaction->transactionStatusId = $used;
            $transaction->save();

            // $masayaPoints = MemberMasayaPoint::where('userId', $transaction->userId)->first();
            // if($masayaPoints != null)
            // {
            //     $masayaPoints->masayaPoints += $transaction->accumulatedMasayaPoints;
            //     $masayaPoints->save();
            // }
            // else
            // {
            //     MemberMasayaPoint::create([
            //         'userId' => $transaction->userId,
            //         'masayaPoints' => $transaction->accumulatedMasayaPoints,
            //         'redeemed' => 0
            //     ]);
            // }

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Update Booking Status to Used',
                'description' => 'Update the booking status with transaction number of ' . $transaction->transactionNumber . ' to used.',
            ]);

            return response()->json(['message' => 'Booking Status Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateTodayBookings()
    {
        try {
            $used = TransactionStatus::used();
            $paid = TransactionStatus::paid();
            $transactions = Transaction::whereHas('transactionDeal.transactionHotelDetail', function ($query) {
                $query->whereDate('checkIn', date('Y-m-d'));
            })
                ->with('transactionDeal.transactionHotelDetail')
                ->where('transactionStatusId', $paid)
                ->get();

            foreach ($transactions as $transaction) {
                $transaction->transactionStatusId = $used;
                $transaction->save();

                TransactionActionHistory::create([
                    'transactionId' => $transaction->id,
                    'userId' => 1,
                    'action' => 'SYSTEM: Booking Status updated to USED.',
                    'description' => 'The booking status has been updated to USED.',
                ]);
            }

            return response()->json(['message' => 'Booking Status Updated!'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getFutureHotelBookings($id)
    {
        try {
            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();
            $bookings = TransactionHotelDetail::with('room.roomType')
                ->with('room.ratePlan')
                ->with('transactionDeal.transaction.guestInformation')
                ->with('transactionDeal.transaction.user')
                ->with('transactionDeal.transaction.transactionStatus')
                ->whereHas('room', function ($query) {
                    $query->where('checkIn', '>', date('Y-m-d'));
                })
                ->whereHas('transactionDeal.transaction', function ($query) use ($paid, $used) {
                    $query->where('transactionStatusId', $paid)->orWhere('transactionStatusId', $used);
                })
                ->where('hotelId', $id)
                ->groupBy('transactionDealsId')
                ->get();

            $dates = [];
            for ($x = 0; $x < count($bookings); $x++) {
                $dates[$x] = [];
                $transactionHotelDetail = TransactionHotelDetail::where('transactionDealsId', $bookings[$x]['transactionDealsId'])->with('room')->get();
                foreach ($transactionHotelDetail as $detail) {
                    array_push($dates[$x], $detail['room']['date']);
                }
            }

            return response()->json(['message' => 'success', 'bookings' => $bookings, 'dates' => $dates], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getPastHotelBookings($id)
    {
        try {
            $paid = TransactionStatus::paid();
            $used = TransactionStatus::used();
            $earn = TransactionStatus::earn();
            $cancelled = TransactionStatus::cancelled();
            $cancelledByMasaya = TransactionStatus::cancelledByMasaya();
            $status = [$paid, $used, $earn, $cancelled, $cancelledByMasaya];
            $bookings = TransactionHotelDetail::with('room.roomType')
                ->with('room.ratePlan')
                ->with('transactionDeal.transaction.guestInformation')
                ->with('transactionDeal.transaction.user')
                ->with('transactionDeal.transaction.transactionStatus')
                ->whereHas('room')->where('checkIn', '<=', date('Y-m-d'))
                ->whereHas('transactionDeal.transaction', function ($query) use ($status) {
                    $query->whereIn('transactionStatusId', $status);
                })
                ->where('hotelId', $id)
                ->groupBy('transactionDealsId')
                ->get();
            $dates = [];
            for ($x = 0; $x < count($bookings); $x++) {
                $dates[$x] = [];
                $transactionHotelDetail = TransactionHotelDetail::where('transactionDealsId', $bookings[$x]['transactionDealsId'])->with('room')->get();
                foreach ($transactionHotelDetail as $detail) {
                    array_push($dates[$x], $detail['room']['date']);
                }
            }

            return response()->json(['message' => 'success', 'bookings' => $bookings, 'dates' => $dates], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeTransactionV2(Request $request)
    {
        try {

            $transaction = new Transaction([
                'userId' => $request->input('userId'),
            ]);
            $transaction->save();

            return $transaction;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
