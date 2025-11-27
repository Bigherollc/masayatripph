<?php

namespace Modules\Tours\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageInclusionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {   
        return [
            'details' => new InclusionResource($this->whenLoaded('voucherInclusion'))
        ];
    }
}
