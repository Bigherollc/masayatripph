<?php

namespace Modules\Tours\Transformers;

use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VoucherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArrayOld(Request $request): array
    {
        return [
            'name' => $this->voucherName,
            'description' => $this->description,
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
        $rate = $this->whenLoaded('rate_for_date', function () {
            return $this->rate_for_date;
        });

        if (is_null($rate) && $this->resource && $this->resource->relationLoaded('rate_for_date')) {
            $rate = $this->resource->getRelation('rate_for_date');
        }

        $price = $rate ? $rate->selling_price : $this->price;
        $points = $rate ? ($rate->points ?? $this->masayaPoints) : $this->masayaPoints;
        $currency = $rate ? ($rate->currency ?? 'PHP') : 'PHP';

        return [
            'name' => $this->voucherName,
            'description' => $this->description,
            'quantity' => $this->quantity,
            'pax' => $this->noOfPax,
            //'price' => (new MasayaServices)->convert($this->price)->format(),
            'price' => $price,
            'raw_price' => $price,
            'masaya_points' => $points,
            'valid_from' => \Carbon\Carbon::parse($this->validFrom)->format('F d, Y'),
            'valid_until' => \Carbon\Carbon::parse($this->validUntil)->format('F d, Y'),
            'city' => $this->city,
            'country' => $this->country,
            // 'package_inclusions' => $this->custom_inclusions !== "" ? $this->custom_inclusions : null,
            // 'package_exclusions' => $this->custom_exclusions !== "" ? $this->custom_exclusions : null,
            'images' => ImageResource::collection($this->whenLoaded('voucherImage') ? $this->voucherImage : $this->whenLoaded('voucherImage', function () {
                return $this->voucherImage;
            })),
            'has_dynamic_rate' => !is_null($rate),
            'currency' => $currency,
            'expired' => \Carbon\Carbon::parse($this->validUntil)->isPast() ? true : false
        ];
    }
}
