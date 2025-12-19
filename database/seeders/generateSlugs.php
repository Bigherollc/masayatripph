<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Hotel;
use Modules\Dining\Models\Restaurant;
use App\Models\TravelPackage;
use Illuminate\Support\Str;

class generateSlugs extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $hotels = Hotel::get();
        // foreach ($hotels as $hotel) {
        //     if (empty($hotel->slug)) {
        //         $slug = Str::slug($hotel->hotelName);
        //         $hotel->slug = $slug;
        //         $hotel->save();
        //     }
        // }

        // $restaurants = Restaurant::get();
        // foreach ($restaurants as $restaurant) {
        //     if (empty($restaurant->slug)) {
        //         $slug = Str::slug($restaurant->name);
        //         $restaurant->slug = $slug;
        //         $restaurant->save();
        //     }
        // }

        $packages = TravelPackage::with('voucher')->get();
        foreach ($packages as $package) {
            if (empty($package->slug) && $package->voucher) {

                $originalSlug = Str::slug($package->voucher->voucherName);
                $slug = $originalSlug;
                $count = 1;
                while (TravelPackage::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $count;
                    $count++;
                }

                $package->slug = $slug;
                $package->save();
            }
        }
    }
}
