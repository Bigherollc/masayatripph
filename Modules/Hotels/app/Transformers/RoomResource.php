<?php

namespace Modules\Hotels\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $room_type = $this->roomType;

        return [
            'type' => $room_type->type,
            'bed_configuration' => $room_type->bedConfiguration,
            'description' => $room_type->description,
            'images' => RoomImageResource::collection($room_type->roomImage),
        ];
    }
}
