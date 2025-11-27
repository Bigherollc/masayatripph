<?php

namespace Modules\Bookings\Transformers;

use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {       
        // Add null checks before accessing array elements
        $transactionDeal = $this->transactionDeal;
        
        if (!$transactionDeal || $transactionDeal->count() === 0) {
            return [];
        }
        
        $firstDeal = $transactionDeal[0];        
        $transaction = $firstDeal->transactionTravelPackageDetail[0];
        $travel_package = $transaction->travelPackage;
        $voucher = $travel_package->voucher;
        $merchant = $travel_package->merchant;

        return [
            'voucher_no' => $transaction->voucherNo,
            'itinerary' => $travel_package->itinerary,
            'accommodation' => $travel_package->accommodation,
            'transportation' => $travel_package->transportation,
            'terms_and_conditions' => $merchant->merchantTermsAndConditions->termsAndConditions ?? null,
            'pax' => $transaction->pax,
            'total_voucher' => $transaction->count,
            'latitude' => (float)$travel_package->latitude,
            'longitude' => (float)$travel_package->longitude,
            'desired_date' => Carbon::parse($transaction->desiredDate)->format('d M  Y'),
            'merchant' => [
                'email' => $merchant->email,
                'contact_number' => $merchant->contactNo,
                'terms_and_conditions' =>  $merchant->merchantTermsAndConditions->termsAndConditions ?? null
            ],
            'voucher' => [
                'price' => (new MasayaServices)->convert($voucher->price)->format(),
                'masaya_points_price' =>$voucher->masayaPoints,
                'name' =>$voucher->voucherName,
                'city' => $voucher->city,
                'country' => $voucher->country,
                'description' => $voucher->description,
                'images' => ImageResourceV2::collection($voucher->voucherImage),
                'inclusions' => PackageInclusionResource::collection($voucher->packageInclusion),
                'exclusions' => PackageExclusionResource::collection($voucher->packageExclusion),
            ]
        ];
    }
}
