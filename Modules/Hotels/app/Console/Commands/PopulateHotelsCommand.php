<?php

namespace Modules\Hotels\Console\Commands;

use App\Models\Hotel;
use App\Models\HotelPropertyType;
use App\Models\HotelContactPerson;
use App\Models\HotelFacility;
use App\Models\HotelImage;
use App\Models\CancellationPolicy;
use App\Models\TermsAndConditions;
use App\Models\Country;
use App\Models\Facility;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PopulateHotelsCommand extends Command
{
    protected $signature = 'hotels:populate {count=10 : Number of hotels to create}';
    
    protected $description = 'Populate the database with sample hotel data';

    public function handle()
    {
        $count = (int) $this->argument('count');
        $faker = Faker::create();
        
        $this->info("Creating {$count} sample hotels...");
        
        // Get required data
        $propertyTypes = HotelPropertyType::all();
        $countries = Country::all();
        $facilities = Facility::all();
        
        if ($propertyTypes->isEmpty()) {
            $this->error('No hotel property types found. Please seed property types first.');
            return 1;
        }
        
        if ($countries->isEmpty()) {
            $this->error('No countries found. Please seed countries first.');
            return 1;
        }

        $progressBar = $this->output->createProgressBar($count);
        $progressBar->start();

        for ($i = 0; $i < $count; $i++) {
            DB::transaction(function () use ($faker, $propertyTypes, $countries, $facilities) {
                // Create hotel
                $hotel = Hotel::create([
                    'propertyTypeId' => $propertyTypes->random()->id,
                    'hotelName' => $faker->company . ' Hotel',
                    'contactNumber' => $faker->phoneNumber,
                    'email' => $faker->companyEmail,
                    'address' => $faker->streetAddress,
                    'city' => $faker->city,
                    'province' => $faker->state,
                    'postal' => $faker->postcode,
                    'country' => $countries->random()->name,
                    'latitude' => $faker->latitude(10, 20), // Philippines area
                    'longitude' => $faker->longitude(115, 125), // Philippines area
                    'starRating' => $faker->numberBetween(1, 5),
                    'contractExpiration' => $faker->dateTimeBetween('+1 year', '+5 years')->format('Y-m-d'),
                    'minimumRate' => $faker->numberBetween(1000, 10000),
                    'description' => $faker->paragraph(3),
                    'checkIn' => $faker->time('H:i', '16:00'),
                    'checkOut' => $faker->time('H:i', '12:00'),
                    'isHighlight' => $faker->boolean(20), // 20% chance of being highlighted
                    'contract' => 'sample_contracts/sample_contract.pdf',
                ]);

                // Create contact person
                HotelContactPerson::create([
                    'hotelId' => $hotel->id,
                    'firstName' => $faker->firstName,
                    'lastName' => $faker->lastName,
                    'email' => $faker->email,
                    'contactNumber' => $faker->phoneNumber,
                    'designation' => $faker->randomElement(['Manager', 'Assistant Manager', 'Front Desk', 'Supervisor']),
                ]);

                // Create sample hotel images
                for ($j = 0; $j < $faker->numberBetween(3, 8); $j++) {
                    HotelImage::create([
                        'hotelId' => $hotel->id,
                        'imagePath' => 'sample_images/hotel_' . $faker->numberBetween(1, 10) . '.jpg',
                        'isPrimary' => $j === 0 ? 1 : 0, // First image is primary
                    ]);
                }

                // Assign random facilities
                if ($facilities->isNotEmpty()) {
                    $selectedFacilities = $facilities->random($faker->numberBetween(3, min(10, $facilities->count())));
                    foreach ($selectedFacilities as $facility) {
                        HotelFacility::create([
                            'hotelId' => $hotel->id,
                            'facilityId' => $facility->id,
                        ]);
                    }
                }

                // Create cancellation policy
                $isWithCancellationFee = $faker->boolean(70);
                $isRefundable = $faker->boolean(80);
                
                CancellationPolicy::create([
                    'hotelId' => $hotel->id,
                    'daysToCancel' => $faker->numberBetween(1, 7),
                    'isWithCancellationFee' => $isWithCancellationFee,
                    'cancellationFee' => $isWithCancellationFee ? $faker->numberBetween(500, 2000) : 0,
                    'isRefundable' => $isRefundable,
                    'refund' => $isRefundable ? $faker->numberBetween(50, 100) : 0,
                    'policy' => $faker->paragraph(2),
                ]);

                // Create terms and conditions
                TermsAndConditions::create([
                    'hotelId' => $hotel->id,
                    'title' => $hotel->hotelName . ' Terms and Conditions',
                    'termsAndConditions' => $faker->paragraphs(5, true),
                    'status' => 1,
                ]);
            });

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();
        $this->info("Successfully created {$count} hotels!");
        
        return 0;
    }
}