<?php

namespace App\Services;

use App\Mail\BookingReceiptMail;
use App\Mail\Hotel\CustomerConfirmation;
use App\Mail\Hotel\HotelConfirmation;
use App\Mail\HotelBookingConfirmationMail;
use App\Mail\Voucher\Customer\ConfirmTourEmail;
use App\Mail\Voucher\Merchant\MerchantConfirmTourEmail;
use App\Models\CancellationPolicy;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionStatus;
use App\Models\TransactionTravelPackageDetail;
use App\Models\TransactionType;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Modules\Dining\Emails\VoucherMail;
use Modules\EmailTemplates\Events\HotelBooking;

class BookingService
{
    public static function make() {}

    public static function sendMail($id) {
        $transaction = Transaction::find($id);
        info($transaction->transactionType()->transactionTypeId);
        if ($transaction->transactionType()->transactionTypeId === 1) {
            self::hotelMail($id);
            info('Hotel Booking');
        }
        if ($transaction->transactionType()->transactionTypeId === 2) {
            self::tourMail($id);
            info('Tour Booking');
        }

    }

    public static function hotelMail($id)
    {
        try {
            info('Start transaction');

            DB::beginTransaction();

            // save transaction
            $paid = TransactionStatus::paid();
            $transaction = Transaction::with('user')->with('transactionDeal.transactionHotelDetail.room.roomType.hotel')->with('guestInformation')->find($id);

            // check if transaction has been paid - using this to validate that action has been made (nagdodoble kasi if the customer click redirect payment from paymaya)

            // only if transaction has no existing transaction number
            $transactionNumber = $transaction->transactionNumber;

            // update room availability count
            $dates = [];
            foreach ($transaction['transactionDeal'][0]['transactionHotelDetail'] as $transactionHotelDetail) {
                $roomType = $transactionHotelDetail['room']['roomType']['type'];
                array_push($dates, $transactionHotelDetail['room']['date']);

                $room = Room::with('ratePlan.inclusion.amenity')->find($transactionHotelDetail['room']['id']);
                $remainingAvailability = $room->availability - $transactionHotelDetail['count'];

                Room::where('date', $transactionHotelDetail['room']['date'])->where('roomTypeId', $room['roomTypeId'])
                    ->update(['availability' => $remainingAvailability]);

                $checkIn = $transactionHotelDetail['checkIn'];
                $checkOut = $transactionHotelDetail['checkOut'];
                $count = $transactionHotelDetail['count'];
                $hotelName = $transactionHotelDetail['hotel']['hotelName'];
                $hotelNo = $transactionHotelDetail['hotel']['contactNumber'];
                $hotelCheckIn = $transactionHotelDetail['hotel']['checkIn'];
                $hotelCheckOut = $transactionHotelDetail['hotel']['checkOut'];
                $location = $transactionHotelDetail['hotel']['address'].' '.$transactionHotelDetail['hotel']['city'].', '.$transactionHotelDetail['hotel']['country'];
                $cancellation = CancellationPolicy::where('hotelId', $transactionHotelDetail['hotelId'])->first();
            }

            if ($cancellation) {
                $daysToCancel = $cancellation->daysToCancel;
                $cancellationFee = $cancellation->cancellationFee;
                $policy = $cancellation->policy;

                if ($cancellation->cancellationFee > 0) {
                    $cancellationCost = $transaction->amountPaid * ($cancellationFee / 100);
                } else {
                    $cancellationCost = 0;
                }
            } else {
                $daysToCancel = 0;
                $cancellationFee = 0;
                $cancellationCost = 0;
                $policy = 'No Cancellation Policy';
            }
            $cancelUntil = date('F j, Y', strtotime('-'.$daysToCancel.'days '.$checkIn));

            $transaction->transactionStatusId = $paid;
            $transaction->orderDate = now();
            $transaction->paymentReferenceNo = Str::uuid();
            $transaction->save();

            if (count($dates) > 1) {
                $stayDate = date('F j, Y', strtotime($dates[0])).' to '.date('F j, Y', strtotime($dates[count($dates) - 1]));
            } else {
                $stayDate = date('F j, Y', strtotime($dates[0]));
            }

            $guestInformation = $transaction['guestInformation'][0];
            $hotelEmail = $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']['email'];
            $customerEmail = $transaction['user']['email'];
            $details = [
                'subject' => 'Masaya Trip: Confirmed Booking - '.$transactionNumber,
                'guestName' => $guestInformation['fullName'],
                'email' => $guestInformation['email'],
                'mobileNo' => $guestInformation['mobileNo'],
                'roomType' => $roomType,
                'hotelName' => $hotelName,
                'hotelNo' => $hotelNo,
                'hotelEmail' => $hotelEmail,
                'user' => $transaction['user']['firstName'].' '.$transaction['user']['lastName'],
                'dates' => $stayDate,
                'transactionNumber' => $transactionNumber,
                'cancelUntil' => $cancelUntil,
                'checkIn' => date('D, F j, Y', strtotime($checkIn)),
                'checkOut' => date('D, F j, Y', strtotime($checkOut)),
                'checkInTime' => date('g:i A', strtotime($hotelCheckIn)),
                'checkOutTime' => date('g:i A', strtotime($hotelCheckOut)),
                'reservation' => count($dates).' night(s), '.$count.' room(s)',
                'ratePlan' => $room['ratePlan']['inclusion'],
                'location' => $location,
                'amountPaid' => $transaction->currency.' '.number_format($transaction->amountPaid),
                'referenceNo' => $transaction->paymentReferenceNo,
                'paymentMethod' => $transaction->paymentMethod,
                'cancellationFee' => $cancellationFee,
                'currency' => $transaction->currency,
                'cancellationCost' => $cancellationCost,
                'policy' => $policy,
                'cancellationLink' => env('APP_URL').'/bookingDetail/'.Crypt::encryptString($id),
                'specialRequest' => $transaction->specialRequest,
            ];

            // from admin

            Mail::to($hotelEmail)->send(new HotelConfirmation($details));
            Mail::to([$customerEmail, $guestInformation['email']])->send(new HotelBookingConfirmationMail($details));
            self::generateReceipt($details);
            info('Mail Sent');

            event(new HotelBooking(Auth::user(), $transaction, $transaction['transactionDeal'][0]['transactionHotelDetail'][0]['hotel']));


            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Confirmed Hotel Booking',
                'description' => $transaction->transactionNumber.' booking has been confirmed.',
            ]);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            info('Mail Sent Error');
            info('Error: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public static function tourMail($id)
    {
        try {

            DB::beginTransaction();

            // save transaction
            $paid = TransactionStatus::paid();
            $transaction = Transaction::with('user')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion')
                ->with('guestInformation')
                ->find($id);



            // only if transaction has no existing transaction number
            $transactionNumber = $transaction->transactionNumber;

            // update voucher availability count
            $voucher = Voucher::find($transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->travelPackage->voucherId);
            $voucher->quantity -= $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->count;
            $voucher->save();

            $transaction->transactionStatusId = $paid;
            $transaction->orderDate = date('Y-m-d');
            $transaction->paymentReferenceNo = Str::uuid();
            $transaction->save();

            TransactionTravelPackageDetail::whereHas('transactionDeal', function ($query) use ($id) {
                $query->where('transactionId', $id);
            })->update(['transactionStatusId' => TransactionStatus::paid()]);

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::id(),
                'action' => 'Paid Tour Voucher',
                'description' => $transaction->transactionNumber.' booking has been confirmed and paid.',
            ]);

            DB::commit();

            $customerEmail[0] = Auth::user()->email;
            if ($transaction['guestInformation'][0]['email'] != Auth::user()->email) {
                $customerEmail[1] = $transaction['guestInformation'][0]['email'];
            }

            $customerMobile[0] = Auth::user()->mobileNumber;
            if ($transaction['guestInformation'][0]['mobileNo'] != Auth::user()->mobileNumber) {
                $customerMobile[1] = $transaction['guestInformation'][0]['mobileNo'];
            }

            $emailBody = [
                'subject' => 'Masaya Trip: Confirm Voucher Booking - '.$transactionNumber,
                'guestInformation' => $transaction['guestInformation'][0],
                'voucherNos' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'],
                'travelPackageDetails' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage'],
                'voucherDetails' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['voucher'],
                'inclusions' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['voucher']['packageInclusion'],
                'exclusions' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['voucher']['packageExclusion'],
                'merchantDetails' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['merchant'],
                'transactionNo' => $transactionNumber,
                'paymentMethod' => $transaction->paymentMethod,
                'amount' => $transaction->amountPaid,
                'currency' => $transaction->currency,
                'paymentReferenceNo' => $transaction->paymentReferenceNo,
                'specialRequest' => $transaction->specialRequest,
                'customerMobile' => $customerMobile,
                'customerEmail' => $customerEmail,
                'voucherLink' => env('APP_URL').'/tourBookingDetail/'.Crypt::encryptString($id),
                'desiredDate' => $transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['desiredDate'],
            ];

            Mail::to($customerEmail)->send(new ConfirmTourEmail($emailBody));
            Mail::to($transaction['transactionDeal'][0]['transactionTravelPackageDetail'][0]['travelPackage']['merchant']['email'])->send(new MerchantConfirmTourEmail($emailBody));

            return response()->json(['message' => 'Successfully Paid!', 'transaction' => $transaction], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public static function generateReceipt($data)
    {

        $pdfContent = PDFGeneratorService::generateFromView(
            'pdf.receipt.booking',
            $data,
            $data['transactionNumber'] . '.pdf'
        );

        Mail::to($data['email'])->send(new BookingReceiptMail($data, $pdfContent));

        return response()->json(['message' => 'Receipt sent.']);
    }
}
