<?php

namespace Modules\Hotels\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\MasayaServices;

class FacilityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => (new MasayaServices)->translateVue($this->category),
            'facility' => $this->facility
        ];
    }
}
