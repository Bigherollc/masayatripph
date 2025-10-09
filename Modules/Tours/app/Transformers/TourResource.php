<?php

namespace Modules\Tours\Transformers;

use App\Services\MasayaServices;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class TourResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $voucher = $this->voucher;

        return [
            'id' => Crypt::encryptString($this->id),
            'name' => $voucher->voucherName,
            'price' => (new MasayaServices)->convert($voucher->price)->format()   ,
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


//     public function toArray(Request $request): array
// {
//     $voucher = $this->voucher;

//     // Get the lowest available rate (added in searchTour query eager load)
//     $rate = $this->rates->first() ?? null;

//     return [
//         'id' => Crypt::encryptString($this->id),
//         'name' => $voucher->voucherName,
//         'price' => $rate
//             ? (new MasayaServices)->convert($rate->min_price)->format()
//             : (new MasayaServices)->convert($voucher->price)->format(),
//         'masaya_points' => $rate
//             ? $rate->points
//             : $voucher->masayaPoints,
//         'valid_until' => \Carbon\Carbon::parse($voucher->validUntil)->format('F d, Y'),
//         'city' => $voucher->city,
//         'country' => $voucher->country,
//         'pax' => $voucher->noOfPax,
//         'images' =>  $this->when(
//             $this->relationLoaded('voucher') &&
//             $this->voucher->relationLoaded('voucherImage'),
//             function () {
//                 return ImageResource::collection($this->voucher->voucherImage()->get());
//             }
//         )
//     ];
// }

}
