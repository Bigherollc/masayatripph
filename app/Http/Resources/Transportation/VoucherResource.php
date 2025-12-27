<?php

namespace App\Http\Resources\Transportation;

use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VoucherResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        // Transportation might not use dynamic rates yet, so base price is voucher price
        $basePrice   = $this->price;
        $basePoints  = $this->masayaPoints;

        // Convert to session currency
        $currency = session('currency', 'PHP');

        $masayaServices = new MasayaServices;
        $convertedPrice = $masayaServices->convertValue($basePrice, $currency);

        return [
            'name'        => $this->voucherName,
            'description' => $this->description,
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
            'package_inclusions' => $this->custom_inclusions !== "" ? $this->custom_inclusions : 'N/A',
            'package_exclusions' => $this->custom_exclusions !== "" ? $this->custom_exclusions : 'N/A',

            'has_dynamic_rate' => false,
            'expired'          => \Carbon\Carbon::parse($this->validUntil)->isPast(),
        ];
    }
}
