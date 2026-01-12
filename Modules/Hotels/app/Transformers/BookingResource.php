<?php

namespace Modules\Hotels\Transformers;

use App\Services\MasayaServices;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $hotel = $this->hotel;

        return [
            'rooms' => $this->count,
            'adults' => $this->adults,
            'children' => $this->children,
            'check_in' => Carbon::parse($this->checkIn)->format('F j, Y'),
            'check_out' => Carbon::parse($this->checkOut)->format('F j, Y'),
            'hotel' => [
                'id' => Crypt::encryptString($hotel->id),
                'name' => app(MasayaServices::class)->translate($hotel->hotelName, 'hotels'),
                'address' => app(MasayaServices::class)->translate($hotel->address, 'hotels'),
                'city' => app(MasayaServices::class)->translate($hotel->city, 'hotels'),
                'country' => app(MasayaServices::class)->translate($hotel->country, 'hotels'),
                'starRating' => $hotel->starRating,
                'image' => $hotel->image,
                'room' => new RoomResource($this->room),
            ],
            'transaction' => new TransactionResource($this->transactionDeal->transaction),
        ];
    }
}
