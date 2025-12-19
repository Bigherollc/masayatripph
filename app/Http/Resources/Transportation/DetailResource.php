<?php

namespace App\Http\Resources\Transportation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class DetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $voucherModel = $this->whenLoaded('voucher') ? $this->voucher : null;

        return [
            'id' => Crypt::encryptString($this->id),
            'details' => $voucherModel ? new VoucherResource($voucherModel) : null,
            'schedules' => $this->whenLoaded('schedules'),
            'startingPoint' => $this->startingPoint,
            'endPoint' => $this->endPoint,
            'startTime' => $this->startTime,
            'endTime' => $this->endTime,
            'terms_and_conditions' => $this->when(
                $this->relationLoaded('merchant') &&
                    $this->merchant->relationLoaded('merchantTermsAndConditions'),
                function () {
                    return $this->merchant->merchantTermsAndConditions->termsAndConditions ?? null;
                }
            )
        ];
    }
}
