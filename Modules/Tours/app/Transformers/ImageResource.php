<?php

namespace Modules\Tours\Transformers;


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
            'url'   => getImageResource($this->imagePath)
        ];
    }
}
