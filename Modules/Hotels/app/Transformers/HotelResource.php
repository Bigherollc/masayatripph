<?php

namespace Modules\Hotels\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;
use App\Services\MasayaServices;

class HotelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            // 'id' => Crypt::encryptString($this->id),
            'id' => $this->slug,
            'name' => app(MasayaServices::class)->translate($this->hotelName, 'hotels'),
            'name_localized' => app(MasayaServices::class)->translate($this->hotelName, 'hotels'),
            'address' => $this->address,
            'city' => app(MasayaServices::class)->translate($this->city, 'hotels'),
            'city_localized' => app(MasayaServices::class)->translate($this->city, 'hotels'),
            'country' => app(MasayaServices::class)->translate($this->country, 'hotels'),
            'country_localized' => app(MasayaServices::class)->translate($this->country, 'hotels'),
            'starRating' => $this->starRating,
            'image' => $this->image,
            'room_price' => app(MasayaServices::class)->convert($this->room_price)->format(),
            'room_point' => number_format($this->room_point),
            'room' => $this->room[0] ?? []
        ];
    }
}
