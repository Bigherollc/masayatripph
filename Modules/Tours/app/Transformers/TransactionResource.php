<?php

namespace Modules\Tours\Transformers;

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
        $travel_package_detail = $this->transactionDeal[0]->transactionTravelPackageDetail[0];
        return [
            'id' => Crypt::encryptString($this->id),
            'unit_price' => $this->unitPrice,
            'total_price' => $this->totalPrice,
            'total_voucher' => $travel_package_detail->count,
            'total_pax' =>  $travel_package_detail->pax,
            'desired_date' =>  Carbon::parse($travel_package_detail->desiredDate)->format('F d, Y'),
            'tour' => new DetailResource($travel_package_detail->travelPackage)
        ];
    }
}
