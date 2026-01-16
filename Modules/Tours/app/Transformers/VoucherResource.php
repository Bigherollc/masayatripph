<?php

namespace Modules\Tours\Transformers;

use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Preference\Models\Currency;

class VoucherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArrayOld(Request $request): array
    {
        return [
            'name' => app(MasayaServices::class)->translate($this->voucherName, ''),
            'description' =>  app(MasayaServices::class)->translate($this->description, ''),
            'quantity' => $this->quantity,
            'pax' => $this->noOfPax,
            //'price' => (new MasayaServices)->convert($this->price)->format(),
            'price' => $this->price,
            'masaya_points' => $this->masayaPoints,
            'valid_from' => \Carbon\Carbon::parse($this->validFrom)->format('F d, Y'),
            'valid_until' => \Carbon\Carbon::parse($this->validUntil)->format('F d, Y'),
            'city' => $this->city,
            'country' => $this->country,
            // 'package_inclusions' => PackageInclusionResource::collection($this->whenLoaded('packageInclusion')),
            // 'package_exclusions' => PackageExclusionResource::collection($this->whenLoaded('packageExclusion')),
            'package_inclusions' => $this->custom_inclusions !== "" ? $this->custom_inclusions : null,
            'package_exclusions' => $this->custom_exclusions !== "" ? $this->custom_exclusions : null,
            'images' => ImageResource::collection($this->whenLoaded('voucherImage')),
            'expired' => \Carbon\Carbon::parse($this->validUntil)->isPast() ? true : false
        ];
    }


    public function toArray(Request $request): array
    {
        // Detect dynamic rate
        $rate = $this->relationLoaded('rate_for_date')
            ? $this->getRelation('rate_for_date')
            : null;

        // Determine base values
        $basePrice   = $rate->selling_price ?? $this->price;
        $basePoints  = $rate->points ?? $this->masayaPoints;
        $baseCurrency = $rate->currency ?? 'PHP';

        // Convert to session currency
        $currency = session('currency', 'PHP');
        $currencyRate = 1;

        // if ($currency !== $baseCurrency) {
        //     $currencyModel = Currency::where('code', $currency)->first();
        //     if ($currencyModel) {
        //         $currencyRate = $currencyModel->convert_rate;
        //     }
        // }

        // $convertedPrice = $basePrice * $currencyRate;
        $masayaServices = new MasayaServices;
        $convertedPrice = $masayaServices->convertValue($basePrice, $currency);
        return [
            'name' => (new \App\Services\MasayaServices)->translateContent('tour', $this->travel_package_id_for_translation ?? $this->travelPackage->id, 'title', $this->voucherName),
            'description' => (new \App\Services\MasayaServices)->translateContent('tour', $this->travel_package_id_for_translation ?? $this->travelPackage->id, 'description', $this->description),
            'quantity'    => $this->quantity,
            'pax'         => $this->noOfPax,

            // numeric values (Vue-friendly)
            'price'       => $convertedPrice,
            'raw_price'   => $basePrice, // without conversion
            'currency'    => $currency,

            'masaya_points' => $basePoints,

            // formatted values (Blade-friendly)
            'formatted_price' => (new \App\Services\MasayaServices)->convert($convertedPrice),

            'valid_from'  => \Carbon\Carbon::parse($this->validFrom)->format('F d, Y'),
            'valid_until' => \Carbon\Carbon::parse($this->validUntil)->format('F d, Y'),

            'city'    => $this->city,
            'country' => $this->country,

            'images' => ImageResource::collection(
                $this->whenLoaded('voucherImage') ? $this->voucherImage : []
            ),
            'package_inclusions' => $this->custom_inclusions !== "" ? (new \App\Services\MasayaServices)->translateContent('tour', $this->travel_package_id_for_translation ?? $this->travelPackage->id, 'inclusions', $this->custom_inclusions) : 'N/A',
            'package_exclusions' => $this->custom_exclusions !== "" ? (new \App\Services\MasayaServices)->translateContent('tour', $this->travel_package_id_for_translation ?? $this->travelPackage->id, 'exclusions', $this->custom_exclusions) : 'N/A',

            'has_dynamic_rate' => !is_null($rate),
            'expired'          => \Carbon\Carbon::parse($this->validUntil)->isPast(),
        ];
    }
}
