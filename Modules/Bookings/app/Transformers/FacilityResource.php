<?php

namespace Modules\Bookings\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FacilityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {   
        return [
            'label' => $this->facility->facility,
            'icon' =>  $this->facility->category->icon,
            'highlight' => $this->isHighlight
        ];
    }
}
