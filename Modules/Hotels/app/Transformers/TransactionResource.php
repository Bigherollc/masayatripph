<?php

namespace Modules\Hotels\Transformers;

use App\Services\MasayaServices;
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
        return [
            'id' => Crypt::encryptString($this->id),
            'transaction_no' => $this->transactionNumber,
            'payment_reference_no'  =>  $this->paymentReferenceNo,
            'unit_price' => $this->unitPrice,
            'total_price' => $this->totalPrice,
            'amount_paid' =>  $this->currency != 'MP' ? (new MasayaServices)->convert($this->amountPaid)->format() : $this->amountPaid,
            'currency' => $this->currency,
            'payment_method' => $this->specialRequest,
            'order_date' => $this->orderDate,
            'special_request' => $this->specialRequest,
        ];
    }
}
