<?php

namespace App\Http\Resources\Transaction;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelTransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'paymentMethod' => $this->paymentMethod,
            'specialRequest' => $this->specialRequest,
            'guestName' => $this->whenLoaded('user',function ($user){
                return "$user->firstName $user->lastName";
            }),
        ];
    }
}
