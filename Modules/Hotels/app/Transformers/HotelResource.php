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
            'name' => $this->hotelName,
            'address' => $this->address,
            'city' => $this->city,
            'country' => $this->country,
            'starRating' => $this->starRating,
            'image' => $this->image,
            'room_price' => (new MasayaServices)->convert($this->room_price)->format(),
            'room_point' => number_format($this->room_point),
            'room' => $this->room[0] ?? []
        ];
    }
}
