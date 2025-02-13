<?php

namespace Modules\Bookings\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'primary' => $this->isPrimary,
            'url'   => Storage::url($this->imagePath)
        ];
    }
}
