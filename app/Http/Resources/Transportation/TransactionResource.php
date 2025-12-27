<?php

namespace App\Http\Resources\Transportation;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $transportation_detail = $this->transactionDeal[0]->transactionTransportationDetails[0];
        return [
            'id' => Crypt::encryptString($this->id),
            'unit_price' => $this->unitPrice,
            'total_price' => $this->totalPrice,
            'total_voucher' => 1, // Transportation usually 1 voucher/booking or logic differ? Tours uses count. TransportationDetail has 'count' (passengers).
            // Tour Resource used: 'total_voucher' => $travel_package_detail->count.
            // Transportation Detail 'count' is passengers.
            'total_pax' =>  $transportation_detail->count,
            'desired_date' =>  Carbon::parse($transportation_detail->consumedAt)->format('F d, Y'),
            'transportation' => new DetailResource($transportation_detail->transportation)
        ];
    }
}
