<?php

namespace Modules\RoomTypes\Services;

use App\Models\RoomType;

class RoomTypeServices
{
    public function handle()
    {
        //
    }

    public function fetchAllHotelRoomType($id)
    {
        return RoomType::with(['hotel', 'room', 'roomImage'])
            ->where('hotelId', $id)
            ->get();
    }
}
