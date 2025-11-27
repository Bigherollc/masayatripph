<?php

namespace Database\Seeders;

use App\Models\FacilityCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $standardRoomAmenities = FacilityCategory::where('category', 'Standard Room Amenities')->first();
        $basicHotelFacilities = FacilityCategory::where('category', 'Basic Hotel Facilities')->first();
        $diningAndBeverage = FacilityCategory::where('category', 'Dining and Beverage')->first();
        $wellnessAndRecreation = FacilityCategory::where('category', 'Wellness and Recreation')->first();
        $businessFacilities = FacilityCategory::where('category', 'Business Facilities')->first();
        $familyAmenities = FacilityCategory::where('category', 'Family-Friendly Amenities')->first();
        $additionalServices = FacilityCategory::where('category', 'Additional Services')->first();
        $safetyAndSecurity = FacilityCategory::where('category', 'Safety and Security')->first();
        $propertyServices = FacilityCategory::where('category', 'Property Services')->first();
        $servicesAndConvenience = FacilityCategory::where('category', 'Services and conveniences')->first();
        $gettingAround = FacilityCategory::where('category', 'Getting around')->first();
        $entertainment = FacilityCategory::where('category', 'Entertainment')->first();
        $internetAccess = FacilityCategory::where('category', 'Internet access')->first();
        $forTheKids = FacilityCategory::where('category', 'For the kids')->first();
        $cleanlinessAndSafety = FacilityCategory::where('category', 'Cleanliness and safety')->first();

        $data = [
            // Standard Room Amenities
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Bed (with pillows and bed linens)'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Nightstands (with lamps)'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'WiFi Access'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Desk (with a chair)'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Closet or Wardrobe (with hangers)'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Dresser or Drawers'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'TV (usually with cable or satellite channels)'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Telephone'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Alarm Clock'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Air Conditioning'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Curtains or Blinds'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'International Power Plugs'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'In-room safe box'],
            ['categoryId' => $standardRoomAmenities->id, 'facility' => 'Bathroom basic Amenities'],

            // Basic Hotel Facilities
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Reception/Front Desk: 24-hour service, concierge, luggage storage-setting.'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Lobby'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Elevators: In multi-story buildings.'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Free Wi-Fi'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Parking: On-site parking, valet service.'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Housekeeping: Daily cleaning, linen change, turndown service.'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Air Condition'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Flat-screen Television: Cable or satellite channels.'],
            ['categoryId' => $basicHotelFacilities->id, 'facility' => 'Telephone: In-room and at reception.'],

            // Dining and Beverage
            ['categoryId' => $diningAndBeverage->id, 'facility' => 'Restaurant: On-site dining with local and international cuisine.'],
            ['categoryId' => $diningAndBeverage->id, 'facility' => 'Bar/Lounge: For drinks and casual socializing.'],
            ['categoryId' => $diningAndBeverage->id, 'facility' => 'Room Service: In-room dining options.'],
            ['categoryId' => $diningAndBeverage->id, 'facility' => 'Cafe/Coffee Shop: Casual dining and beverages.'],

            // Wellness and Recreation
            ['categoryId' => $wellnessAndRecreation->id, 'facility' => 'Swimming Pool: Outdoor or indoor pools, sometimes with a poolside bar.'],
            ['categoryId' => $wellnessAndRecreation->id, 'facility' => 'Fitness Center/Gym: Equipped with exercise machines and weights.'],
            ['categoryId' => $wellnessAndRecreation->id, 'facility' => 'Spa/Massage Services: Various treatments, sauna, steam room.'],
            ['categoryId' => $wellnessAndRecreation->id, 'facility' => 'Jacuzzi/Hot Tub'],

            // Business Facilities
            ['categoryId' => $businessFacilities->id, 'facility' => 'Business Center: Computers, printers, and other office services.'],
            ['categoryId' => $businessFacilities->id, 'facility' => 'Meeting Rooms: Equipped with audiovisual technology.'],
            ['categoryId' => $businessFacilities->id, 'facility' => 'Conference Halls: For larger events and seminars.'],

            // Family-Friendly Amenities
            ['categoryId' => $familyAmenities->id, 'facility' => 'Kids Club: Activities and entertainment for children.'],
            ['categoryId' => $familyAmenities->id, 'facility' => 'Childcare Services: Babysitting or nanny services.'],
            ['categoryId' => $familyAmenities->id, 'facility' => 'Family Rooms: Larger rooms or suites for families.'],

            // Additional Services
            ['categoryId' => $additionalServices->id, 'facility' => 'Laundry Services: Washing, drying, and ironing.'],
            ['categoryId' => $additionalServices->id, 'facility' => 'Airport Shuttle: Transportation to and from the airport.'],
            ['categoryId' => $additionalServices->id, 'facility' => 'Tours and Travel Desk: Assistance with sightseeing and booking tours.'],
            ['categoryId' => $additionalServices->id, 'facility' => 'Currency Exchange: For international travelers.'],
            ['categoryId' => $additionalServices->id, 'facility' => 'Dry Cleaning: Professional cleaning services.'],
            ['categoryId' => $additionalServices->id, 'facility' => 'Wheelchair Access: Ramps, elevators, accessible rooms.'],
            ['categoryId' => $additionalServices->id, 'facility' => 'Accessible Bathrooms: Grab bars and roll-in showers.'],

            // Safety and Security
            ['categoryId' => $safetyAndSecurity->id, 'facility' => 'In-Room Safe: For valuables.'],
            ['categoryId' => $safetyAndSecurity->id, 'facility' => '24-Hour Security: Surveillance and security personnel.'],
            ['categoryId' => $safetyAndSecurity->id, 'facility' => 'Smoke Detectors: For fire safety.'],
            ['categoryId' => $safetyAndSecurity->id, 'facility' => 'Unique or Luxurious Additions'],
            ['categoryId' => $safetyAndSecurity->id, 'facility' => 'Private Beach Access: For coastal properties.'],
            ['categoryId' => $safetyAndSecurity->id, 'facility' => 'Golf Course: On-site or nearby.'],
            ['categoryId' => $safetyAndSecurity->id, 'facility' => 'Rooftop Bar/Restaurant: With views of the city or landscape.'],
            ['categoryId' => $safetyAndSecurity->id, 'facility' => 'Helipad: For helicopter arrivals.'],

            // Property Services
            ['categoryId' => $propertyServices->id, 'facility' => 'Adult-only property'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Couples only'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Exterior-corridor'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Security [24-hour]'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Check-in/out [private]'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Front desk [24-hour]'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Check-in/out [express]'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Pets allowed'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Check-in [24-hour]'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Buzzer/wireless intercom'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Dog-friendly'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Cat-friendly'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Pet-friendly [charges apply]'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Pets allowed for free'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Safety/security feature'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Allergy-free rooms'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Soundproof rooms'],
            ['categoryId' => $propertyServices->id, 'facility' => 'CCTV outside property'],
            ['categoryId' => $propertyServices->id, 'facility' => 'CCTV in common areas'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Smoke alarms'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Fire extinguisher'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Non-smoking rooms'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Pet facilities'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Litter boxes'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Off-leash areas'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Pet-sitting services'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Pet grooming services'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Service animals are welcome'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Pet bowls'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Café design room'],
            ['categoryId' => $propertyServices->id, 'facility' => "Couple's room"],
            ['categoryId' => $propertyServices->id, 'facility' => 'Mirrored room'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Nightclub design room'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Party design room'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Princess design room'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Women-only property'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Duplex room'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Entire home'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Hotel chain'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Proposal spot'],
            ['categoryId' => $propertyServices->id, 'facility' => 'Filming locations'],

            // Services and conveniences
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Elevator'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Facilities for disabled guests'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Contactless check-in/out'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Food delivery'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Chapel'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Shrine'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Convenience store'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Daily housekeeping'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Fireplace'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Gift/souvenir shop'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Infirmary'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Laundromat'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Postal service'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Luggage storage-setting'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Laundry service'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Dry cleaning'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Concierge'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Safety deposit boxes'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Library'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Cash withdrawal'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Currency exchange'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Salon'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Shops'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Smoking area'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Lockers'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Doorman'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Smoke-free property'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Xerox/fax in business center'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Grooming service'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Meeting/banquet facilities'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Ironing service'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Grooming service'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Meeting/banquet facilities'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Ironing service'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Terrace'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Invoice provided'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Air conditioning in public area'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Heating in public area'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'On-site event hosting'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Beam projector'],
            ['categoryId' => $servicesAndConvenience->id, 'facility' => 'Essential condiments'],

            // Getting around
            ['categoryId' => $gettingAround->id, 'facility' => 'Car power charging station'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Taxi service'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Car park'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Valet parking'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Airport transfer'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Rental car'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Shuttle service'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Car park [on-site]'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Car park [nearby]'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Car park [free of charge]'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Car park [charges apply]'],
            ['categoryId' => $gettingAround->id, 'facility' => 'Bicycle parking'],

            ['categoryId' => $entertainment->id, 'facility' => 'Ticket services'],
            ['categoryId' => $entertainment->id, 'facility' => 'Casino'],
            ['categoryId' => $entertainment->id, 'facility' => 'Tours'],
            ['categoryId' => $entertainment->id, 'facility' => 'Nightclub'],
            ['categoryId' => $entertainment->id, 'facility' => 'Beach'],
            ['categoryId' => $entertainment->id, 'facility' => 'Hammam'],
            ['categoryId' => $entertainment->id, 'facility' => 'Body scrub'],
            ['categoryId' => $entertainment->id, 'facility' => 'Body wrap'],
            ['categoryId' => $entertainment->id, 'facility' => 'Foot bath'],
            ['categoryId' => $entertainment->id, 'facility' => 'On-site activity'],
            ['categoryId' => $entertainment->id, 'facility' => 'on-site entertainment'],
            ['categoryId' => $entertainment->id, 'facility' => 'Pub crawl'],
            ['categoryId' => $entertainment->id, 'facility' => 'Private BBQ facilities'],
            ['categoryId' => $entertainment->id, 'facility' => 'Hinoki bath'],
            ['categoryId' => $entertainment->id, 'facility' => 'Massage chair'],
            ['categoryId' => $entertainment->id, 'facility' => 'Massage bed'],
            ['categoryId' => $entertainment->id, 'facility' => 'Jokgu field'],
            ['categoryId' => $entertainment->id, 'facility' => 'Korean sauna'],
            ['categoryId' => $entertainment->id, 'facility' => 'Complimentary movies'],
            ['categoryId' => $entertainment->id, 'facility' => 'Glamping'],
            ['categoryId' => $entertainment->id, 'facility' => 'In-room computer'],

            // Internet Access
            ['categoryId' => $internetAccess->id, 'facility' => 'Free Wi-Fi in all rooms!'],
            ['categoryId' => $internetAccess->id, 'facility' => 'Wi-Fi [portable rental]'],
            ['categoryId' => $internetAccess->id, 'facility' => 'Wi-Fi in public areas'],
            ['categoryId' => $internetAccess->id, 'facility' => 'Internet [LAN]'],
            ['categoryId' => $internetAccess->id, 'facility' => 'Internet services'],

            // For Kids
            ['categoryId' => $forTheKids->id, 'facility' => 'Kids meal'],
            ['categoryId' => $forTheKids->id, 'facility' => 'Kids safety features'],
            ['categoryId' => $forTheKids->id, 'facility' => 'Family room'],
            ['categoryId' => $forTheKids->id, 'facility' => 'Babysitting service'],
            ['categoryId' => $forTheKids->id, 'facility' => 'Kids facilities'],

            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Daily disinfection in common areas'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Protective screens in common areas'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Physical distancing of at least 1 meter'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'First aid kit'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Free face masks'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Hand sanitizer'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Face coverings on staff'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Hygiene certification'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Sterilizing equipment'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Staff trained in safety protocol'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Safe dining setup'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Body thermometer'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Doctor/nurse on call'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Temperature check for guests and staff'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Daily disinfection in all rooms'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Sanitized kitchen and tableware items'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Breakfast takeaway service'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Individually-wrapped food options'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Hot water linen and laundry washing'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Shared stationery removed'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Cashless payment service'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Hotel room service app'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Anti-viral cleaning products'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Rooms sanitized between stays'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Professional-grade sanitizing services'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Room sanitization opt-out available'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Breakfast in room'],
            ['categoryId' => $cleanlinessAndSafety->id, 'facility' => 'Guest rooms seal after sanitization'],
        ];

        DB::table('facilities')->insert($data);
    }
}
