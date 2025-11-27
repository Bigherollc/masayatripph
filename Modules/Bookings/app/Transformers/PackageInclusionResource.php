<?php

namespace Modules\Bookings\Transformers;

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
            'label' => $this->voucherInclusion->inclusion,
            'icon' => $this->voucherInclusion->icon
        ];
    }
}
