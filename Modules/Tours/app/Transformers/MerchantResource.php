<?php

namespace Modules\Tours\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MerchantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->merchantName,
            'terms_and_conditions' => $this->whenLoaded('merchantTermsAndConditions', function() {
                return $this->merchantTermsAndConditions->termsAndConditions;
            })
        ];
    }
}
