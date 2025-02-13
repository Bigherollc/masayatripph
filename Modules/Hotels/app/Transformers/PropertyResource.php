<?php

namespace Modules\Hotels\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\MasayaServices;

class PropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => (new MasayaServices)->translateVue($this->propertyType),
            'count' => $this->hotel_count
        ];
    }
}
