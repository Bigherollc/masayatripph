<?php

namespace Modules\Tours\Transformers;

use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Modules\Preference\Models\Currency;

class TourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArrayOld(Request $request): array
    {
        $voucher = $this->voucher;

        return [
            'id' => Crypt::encryptString($this->id),
            'name' => $voucher->voucherName,
            'price' => (new MasayaServices)->convert($voucher->price)->format(),
            'masaya_points' => $voucher->masayaPoints,
            'valid_until' => \Carbon\Carbon::parse($voucher->validUntil)->format('F d, Y'),
            'city' => $voucher->city,
            'country' => $voucher->country,
            'pax' => $voucher->noOfPax,
            'images' =>  $this->when(
                $this->relationLoaded('voucher') &&
                    $this->voucher->relationLoaded('voucherImage'),
                function () {
                    return  ImageResource::collection($this->voucher->voucherImage()->get());
                }
            )
        ];
    }


    public function toArray(Request $request): array
    {
        $voucher = $this->voucher;

        // Check if there's a dynamic rate for the requested date
        $rate = $this->whenLoaded('rates', function () {
            return $this->rates->first();
        });

        // Use rate pricing if available, otherwise fall back to voucher pricing
        $price = $rate ? $rate->selling_price : $voucher->price;
        $points = $rate ? $rate->points : $voucher->masayaPoints;
        $currency = $rate ? $rate->currency : 'PHP';

        $currency = session('currency', 'PHP');
        $currency_rate = 1;

        // if ($currency !== ($rate->currency ?? 'PHP')) {
        //     $currencyModel = Currency::where('code', $currency)->first();
        //     if ($currencyModel) {
        //         $currency_rate = $currencyModel->convert_rate;
        //     }
        // }

        // $convertedPrice = number_format($price * $currency_rate, 2);

        $masayaServices = new MasayaServices;
        $convertedPrice = $masayaServices->convertValue($price, $currency);
        return [
            // 'id' => Crypt::encryptString($this->id),
            'id' => $this->slug,
            'name' => (new \App\Services\MasayaServices)->translateContent('tour', $this->id, 'title', $voucher->voucherName),
            // 'price' => (new MasayaServices)->convert($price)->format(),
            'price' => $convertedPrice,
            'raw_price' => $price, // Optional: for frontend calculations
            'masaya_points' => $points,
            'valid_until' => \Carbon\Carbon::parse($voucher->validUntil)->format('F d, Y'),
            'city' => (new \App\Services\MasayaServices)->translate($voucher->city, ''),
            'country' => (new \App\Services\MasayaServices)->translate($voucher->country, ''),
            'pax' => $voucher->noOfPax,
            'has_dynamic_rate' => !is_null($rate),
            'currency' => $currency,
            'availability' => $rate ? $rate->availability : $voucher->quantity,
            'images' => $this->when(
                $this->relationLoaded('voucher') &&
                    $this->voucher->relationLoaded('voucherImage'),
                function () {
                    return ImageResource::collection($this->voucher->voucherImage()->get());
                }
            )
        ];
    }
}
