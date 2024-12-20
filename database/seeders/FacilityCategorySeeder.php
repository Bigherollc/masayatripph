<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilityCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['category' => 'Standard Room Amenities'],
            ['category' => 'Basic Hotel Facilities'],
            ['category' => 'Dining and Beverage'],
            ['category' => 'Wellness and Recreation'],
            ['category' => 'Business Facilities'],
            ['category' => 'Family-Friendly Amenities'],
            ['category' => 'Additional Services'],
            ['category' => 'Property Services'],
            ['category' => 'Safety and Security'],
            ['category' => 'Services and conveniences'],
            ['category' => 'Getting around'],
            ['category' => 'Entertainment'],
            ['category' => 'Internet access'],
            ['category' => 'For the kids'],
            ['category' => 'Cleanliness and safety'],
        ];

        DB::table('facilityCategories')->insert($data);
    }
}
