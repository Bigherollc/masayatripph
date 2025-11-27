<?php

namespace Modules\Bookings\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->fullName,
            'email' => $this->email,
            'type' => $this->type,
        ];
    }
}
