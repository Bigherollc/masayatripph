<?php

namespace Modules\Bookings\Transformers;

use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {

        $transaction_deal = $this->transactionDeal[0];
        
        // Determine status based on transaction status and date logic
        $status = $this->determineBookingStatus($transaction_deal);

        return [
            'id' => Crypt::encryptString($this->id),
            'transaction_no' => $this->transactionNumber,
            'payment_reference_no'  =>  $this->paymentReferenceNo,
            'unit_price' => $this->unitPrice,
            'total_price' => $this->totalPrice,
            'amount_paid' =>  $this->currency != 'MP' ? (new MasayaServices)->convert($this->amountPaid)->format() : $this->amountPaid,
            'masaya_points' =>  $this->paymentMethod === 'Masaya Points' ? $this->amountPaid : 0,
            'currency' => $this->currency,
            'payment_method' => $this->paymentMethod,
            'order_date' => Carbon::parse($this->orderDate)->format('d M  Y'),
            'special_request' => $this->specialRequest,
            'status' => $status,
            'type' => $transaction_deal->transactionType->transactionType,
            'guests' => GuestResource::collection($this->guestInformation),
            'cancellation_reason' => $this->reasonForCancellation,
            'transaction' => $transaction_deal->transactionTypeId == 1 ? new HotelTransactionResource($transaction_deal) : new TourTransactionResource($transaction_deal)
        ];
    }

    /**
     * Determine booking status based on transaction status and dates
     */
    private function determineBookingStatus($transaction_deal)
    {
        // First check if it's cancelled or already marked as used
        if ($this->transactionStatusId == 6) {
            return 'Completed';
        }
        
        // If it's not paid (status 3), it can't be upcoming or completed
        if ($this->transactionStatusId != 3) {
            return 'Cancelled';
        }

        // For paid bookings (status 3), determine based on dates
        $now = Carbon::now();
        $completionTime = Carbon::today()->setTime(12, 0, 0); // 12:00 PM today

        if ($transaction_deal->transactionTypeId == 1) {
            // Hotel booking - check check-in date and time
            $hotel_details = $transaction_deal->transactionHotelDetail;
            if ($hotel_details && count($hotel_details) > 0) {
                $hotelDetail = $hotel_details[0];
                $hotel = $hotelDetail->hotel;
                
                // Get user's timezone from request or use a sensible default
                $bookingTimezone = $this->getUserTimezone($request ?? request());
                
                // Parse check-in date and convert to user's timezone
                $checkInDate = Carbon::parse($hotelDetail->checkIn)->setTimezone($bookingTimezone);
                
                // Get hotel's check-in time (default to 12:00 PM if not available)
                $checkInTime = $hotel && $hotel->checkIn ? 
                    Carbon::parse($hotel->checkIn)->format('H:i:s') : '12:00:00';
                
                // Combine check-in date with check-in time in user's timezone
                $checkInDateTime = Carbon::parse($checkInDate->format('Y-m-d') . ' ' . $checkInTime, $bookingTimezone);
                
                // Get current time in user's timezone
                $nowInUserTimezone = Carbon::now($bookingTimezone);
                
                // If current date and time is greater than check-in date and time
                if ($nowInUserTimezone->greaterThan($checkInDateTime)) {
                    return 'Completed';
                }
                
                return 'Upcoming';
            }
        } else {
            // Tour booking - check desired date
            $tour_details = $transaction_deal->transactionTravelPackageDetail;
            if ($tour_details && count($tour_details) > 0) {
                $desiredDate = Carbon::parse($tour_details[0]->desiredDate);
                
                // If desired date has passed or it's past 12 PM on the desired day
                if ($desiredDate->isPast() || 
                    ($desiredDate->isToday() && $now->greaterThanOrEqualTo($completionTime))) {
                    return 'Completed';
                }
                
                return 'Upcoming';
            }
        }

        // Fallback to original logic if dates are not available
        return 'Upcoming';
    }

    /**
     * Get user's timezone from various sources
     */
    private function getUserTimezone($request = null)
    {
        // Try to get timezone from request header (sent by frontend)
        if ($request && $request->header('X-Timezone')) {
            return $request->header('X-Timezone');
        }
        
        // Try to get timezone from request parameter
        if ($request && $request->input('timezone')) {
            return $request->input('timezone');
        }
        
        // Try to get timezone from session
        if (session()->has('user_timezone')) {
            return session('user_timezone');
        }
        
        // Try to get timezone from authenticated user if available
        if (auth()->check() && auth()->user()->timezone) {
            return auth()->user()->timezone;
        }
        
        // Default fallback - you can make this configurable
        return 'Asia/Manila'; // or config('app.default_user_timezone', 'UTC')
    }
}
