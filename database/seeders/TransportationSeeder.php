<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transportation;
use App\Models\TransportationCategory;
use App\Models\TransportationSchedule;
use App\Models\CarRental;
use App\Models\Merchant;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\MerchantType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransportationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Ensure Categories Exist
        $categories = ['Bus', 'Van', 'Ferry', 'Car Rental', 'Plane'];
        foreach ($categories as $cat) {
            TransportationCategory::firstOrCreate(
                ['transportationCategory' => $cat],
                ['status' => 1]
            );
        }

        // 2. Ensure Merchant Exists
        $merchantType = MerchantType::firstOrCreate(
            ['merchantType' => 'Transportation Provider'],
            [
                'isForTours' => 0,
                'isForDining' => 0,
                'isForTransportation' => 1,
                'isForVisa' => 0,
            ]
        );

        $merchant = Merchant::firstOrCreate(
            ['email' => 'transport@masayatrip.com'],
            [
                'merchantName' => 'Masaya Transport Services',
                'merchantTypeId' => $merchantType->id,
                'contactNo' => '09171234567',
                'status' => 'Active'
            ]
        );

        // 3. Ensure Voucher Category Exists
        $voucherCategory = VoucherCategory::firstOrCreate(
            ['category' => 'Transportation'],
            ['status' => 'Active', 'description' => 'Transportation Vouchers']
        );

        // --- Example 1: Bus Trip ---
        $busCategory = TransportationCategory::where('transportationCategory', 'Bus')->first();

        $busVoucher = Voucher::create([
            'categoryId' => $voucherCategory->id,
            'voucherName' => 'Manila to Baguio Deluxe Bus',
            'quantity' => 100,
            'city' => 'Manila',
            'country' => 'Philippines',
            'validFrom' => Carbon::now(),
            'validUntil' => Carbon::now()->addYear(),
            'noOfPax' => 1,
            'status' => 'Active',
            'price' => 1200.00,
            'description' => 'Comfortable deluxe bus ride with reclining seats and WiFi.',
            'masayaPoints' => 10,
        ]);

        $busTransport = Transportation::create([
            'voucherId' => $busVoucher->id,
            'merchantId' => $merchant->id,
            'transportationCategoryId' => $busCategory->id,
            'startingPoint' => 'Cubao Terminal',
            'endPoint' => 'Baguio City',
            'startTime' => '08:00:00',
            'endTime' => '14:00:00',
        ]);

        // Schedule 1: Morning Trip
        TransportationSchedule::create([
            'transportation_id' => $busTransport->id,
            'starting_point' => 'Cubao Terminal',
            'end_point' => 'Baguio City',
            'city' => 'Manila',
            'country' => 'Philippines',
            'start_time' => '08:00:00',
            'end_time' => '14:00:00',
        ]);

        // Schedule 2: Afternoon Trip
        TransportationSchedule::create([
            'transportation_id' => $busTransport->id,
            'starting_point' => 'Cubao Terminal',
            'end_point' => 'Baguio City',
            'city' => 'Manila',
            'country' => 'Philippines',
            'start_time' => '15:00:00',
            'end_time' => '21:00:00',
        ]);


        // --- Example 2: Car Rental ---
        $carCategory = TransportationCategory::where('transportationCategory', 'Car Rental')->first();

        $carVoucher = Voucher::create([
            'categoryId' => $voucherCategory->id,
            'voucherName' => 'Toyota Innova Rental (24 Hrs)',
            'quantity' => 10,
            'city' => 'Cebu',
            'country' => 'Philippines',
            'validFrom' => Carbon::now(),
            'validUntil' => Carbon::now()->addYear(),
            'noOfPax' => 7,
            'status' => 'Active',
            'price' => 3500.00,
            'description' => 'Self-drive or with driver option available. Fuel not included.',
            'masayaPoints' => 35,
        ]);

        $carTransport = Transportation::create([
            'voucherId' => $carVoucher->id,
            'merchantId' => $merchant->id,
            'transportationCategoryId' => $carCategory->id,
            'startingPoint' => 'Mactan Airport',
            'endPoint' => 'Anywhere in Cebu',
            'startTime' => '00:00:00',
            'endTime' => '23:59:59',
        ]);

        CarRental::create([
            'transportationId' => $carTransport->id,
            'carModel' => 'Toyota Innova 2024',
            'plateNo' => 'ABC-1234',
            'carType' => 'MPV',
            'capacity' => 7,
        ]);

        // --- Example 3: Ferry ---
        $ferryCategory = TransportationCategory::where('transportationCategory', 'Ferry')->first();

        $ferryVoucher = Voucher::create([
            'categoryId' => $voucherCategory->id,
            'voucherName' => 'Batangas to Puerto Galera Ferry',
            'quantity' => 200,
            'city' => 'Batangas',
            'country' => 'Philippines',
            'validFrom' => Carbon::now(),
            'validUntil' => Carbon::now()->addYear(),
            'noOfPax' => 1,
            'status' => 'Active',
            'price' => 600.00,
            'description' => 'Fast craft ferry transfer.',
            'masayaPoints' => 6,
        ]);

        $ferryTransport = Transportation::create([
            'voucherId' => $ferryVoucher->id,
            'merchantId' => $merchant->id,
            'transportationCategoryId' => $ferryCategory->id,
            'startingPoint' => 'Batangas Port',
            'endPoint' => 'Puerto Galera',
            'startTime' => '07:00:00',
            'endTime' => '08:30:00',
        ]);

        TransportationSchedule::create([
            'transportation_id' => $ferryTransport->id,
            'starting_point' => 'Batangas Port',
            'end_point' => 'Puerto Galera',
            'city' => 'Batangas',
            'country' => 'Philippines',
            'start_time' => '07:00:00',
            'end_time' => '08:30:00',
        ]);
    }
}
