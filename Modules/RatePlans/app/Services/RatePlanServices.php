<?php

namespace Modules\RatePlans\Services;

use App\Models\RatePlan;
use Illuminate\Support\Collection;

class RatePlanServices
{
    public function handle()
    {
        //
    }

    /**
     * Fetch active rate plans for a given hotel ID.
     *
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function fetchActiveRatePlans($id): array|Collection
    {
        $today = date('Y-m-d');

        return RatePlan::with([
                'inclusion.amenity',
                'room.ratePlan'
            ])
            ->whereHas('inclusion')
            ->where('hotelId', $id)
            ->where('status', 1)
            ->where(function ($query) use ($today) {
                $query->whereDate('validFrom', '>=', $today)
                      ->orWhereDate('validUntil', '>=', $today);
            })
            ->orderBy('id', 'ASC')
            ->get();
    }

    /**
     * Fetch obsolete rate plans for a given hotel ID.
     *
     * @param int $id
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function fetchObsoleteRatePlans($id): array|Collection
    {
        return RatePlan::with('inclusion.amenity')
                ->with('room.ratePlan')
                ->whereHas('inclusion')
                ->where('hotelId', $id)
                ->where('validUntil', '<=', date('Y-m-d'))
                ->orderBy('id', 'ASC')
                ->get();
    }
}
