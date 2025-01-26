<?php

namespace Modules\MasayaPoints\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\MasayaServices;

class PricesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'price' => (new MasayaServices)->convert($this->price)->format(),
        ];
    }
}
