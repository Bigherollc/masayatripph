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
        if($this->transactionStatusId == 3){
            $status = 'Upcoming';
        } else if($this->transactionStatusId == 6 || $this->transactionStatusId == 6){
            $status = 'Completed';
        } else {
            $status = 'Cancelled';
        }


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
}
