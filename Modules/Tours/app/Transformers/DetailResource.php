<?php

namespace Modules\Tours\Transformers;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class DetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $voucher = $this->voucher;
        return [
            'id' => Crypt::encryptString($this->id),
            'details' => new VoucherResource($this->whenLoaded('voucher')),
            'itinerary' => $this->itinerary,
            'accommodation' => $this->accommodation,
            'transportation' => $this->transportation,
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
