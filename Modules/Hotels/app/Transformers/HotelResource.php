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
            'name' => app(MasayaServices::class)->translateContent('hotel', $this->id, 'title', $this->hotelName),
            'name_localized' => app(MasayaServices::class)->translateContent('hotel', $this->id, 'title', $this->hotelName),
            'address' => $this->address,
            'city' => app(MasayaServices::class)->translate($this->city, 'hotels'),
            'city_localized' => app(MasayaServices::class)->translate($this->city, 'hotels'),
            'country' => app(MasayaServices::class)->translate($this->country, 'hotels'),
            'country_localized' => app(MasayaServices::class)->translate($this->country, 'hotels'),
            'starRating' => $this->starRating,
            'image' => $this->image,
            'room_price' => app(MasayaServices::class)->convertValue($this->room_price),
            'room_point' => number_format($this->room_point),
            'room' => $this->room[0] ?? []
        ];
    }
}
