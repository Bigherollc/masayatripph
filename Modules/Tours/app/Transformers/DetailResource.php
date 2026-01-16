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
    public function toArrayOld(Request $request): array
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
    public function toArray(Request $request): array
    {
        $voucherModel = $this->whenLoaded('voucher') ? $this->voucher : null;

        if ($voucherModel && $this->relationLoaded('rates')) {
            $rate = $this->rates->first();
            $voucherModel->setRelation('rate_for_date', $rate);
        }

        if ($voucherModel) {
            $voucherModel->travel_package_id_for_translation = $this->id;
        }

        return [
            'id' => Crypt::encryptString($this->id),
            'details' => $voucherModel ? new VoucherResource($voucherModel) : null,
            'itinerary' => (new \App\Services\MasayaServices)->translateHtml($this->itinerary, 'tours'),
            'accommodation' => (new \App\Services\MasayaServices)->translateHtml($this->accommodation, 'tours'),
            'transportation' => (new \App\Services\MasayaServices)->translateHtml($this->transportation, 'tours'),
            'terms_and_conditions' => $this->when(
                $this->relationLoaded('merchant') &&
                    $this->merchant->relationLoaded('merchantTermsAndConditions'),
                function () {
                    $defaultTerms = $this->merchant->merchantTermsAndConditions->termsAndConditions ?? null;
                    if (!$defaultTerms) return null;
                    return (new \App\Services\MasayaServices)->translateContent('tour', $this->id, 'terms_and_conditions', $defaultTerms);
                }
            )
        ];
    }
}
