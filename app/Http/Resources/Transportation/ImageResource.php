<?php

namespace App\Http\Resources\Transportation;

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
            'url' => filter_var($this->imagePath, FILTER_VALIDATE_URL) ? $this->imagePath : Storage::url($this->imagePath)
        ];
    }
}
