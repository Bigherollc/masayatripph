<?php

namespace Modules\Dining\Database\Factories;

use Modules\Dining\Models\RestaurantImage;
use Modules\Dining\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

class RestaurantImageFactory extends Factory
{
    protected $model = RestaurantImage::class;

    public function definition()
    {
        $images = [
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/hs8SPTsNAMaMscn5NsaNR5q78QBYBbrtCgL6FsIi.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/rFC18tz0Q1hacCppSUUXQXlrPGAMrrbyYSJWXEHA.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/p1na7UmIow8zvVsvHprBOBGPa2h95iXSaYshtmhS.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/sRRJ6AmvFguffdMw00tAAWQRXMKpOiqGu3z47q24.jpg",
            "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
        ];

        $randomImage = $this->faker->randomElement($images);
        $fileName = basename($randomImage);

        return [
            'restaurant_id' => Restaurant::factory(),
            'path' => $randomImage,
            'file_name' => $fileName,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
