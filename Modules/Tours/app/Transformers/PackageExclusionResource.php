<?php

namespace Modules\Tours\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageExclusionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'details' => new ExclusionResource($this->whenLoaded('voucherExclusion'))
        ];
    }
}
