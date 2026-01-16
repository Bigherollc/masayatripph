<?php

namespace Database\Seeders;

use App\Models\HotelFacility;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RemoveInactiveHotelFacilities extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = [1, 2, 3, 8, 9, 10, 11, 12, 13, 14, 15];

        // 1. Inactivate facility categories
        DB::table('facilityCategories')
            ->whereIn('id', $categoryIds)
            ->update(['status' => 'inactive']);

        // 2. Inactivate facilities under those categories
        DB::table('facilities')
            ->whereIn('categoryId', $categoryIds)
            ->update(['status' => 'inactive']);

        $hotelFacilities = HotelFacility::with('facility')->whereHas('facility', function ($q) {
            $q->where('status', 'inactive');
        })->get();
        foreach ($hotelFacilities as $hotelFacility) {
            $hotelFacility->delete();
        }
    }
}
