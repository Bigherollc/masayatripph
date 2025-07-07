@extends('masayapoints::layouts.master')
@section('title', 'Masaya Trip - Hotels')
{{--@vite(['resources/css/app.css', 'resources/js/app.js'])--}}
@section('customPageCSS')
    <style>
        .custom-font-h1 {
            font-weight: 500;
            font-size: 16px;
            color: #000000;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 14px;
            color: #000000;
        }

        .custom-font-h7 {
            font-weight: 400;
            font-size: 12px;
        }

        .headerBg {
            position: relative;
            /* background-image: url({{ asset('images/header/header1.png') }}); */
            background-color: white;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            /* min-height: 20rem; */

        }

        .headerBg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* background-color: rgba(0, 0, 0, 0.3); */
            z-index: 1;
        }



        /* Hide the scrollbar by default */
        .filter_section {
            max-height: 300px;
            overflow: hidden; /* Hide the scrollbar */
        }

        /* Show scrollbar on hover */
        .filter_section:hover {
            overflow-y: auto; /* Enable vertical scrolling when hovered */
        }

        /* Targeting the scrollbar track */
        .filter_section::-webkit-scrollbar {
            width: 8px; /* Width of the scrollbar */
        }

        /* Styling the scrollbar thumb */
        .filter_section::-webkit-scrollbar-thumb {
            background-color: rgba(246, 20, 205, 0.55); /* Thumb color */
            border-radius: 6px; /* Rounded corners */
        }

        /* Styling the scrollbar track */
        .filter_section::-webkit-scrollbar-track {
            background: #f1f1f1; /* Track color */
            border-radius: 6px; /* Optional: Rounded corners for the track */
        }

        /* Hover effect for the thumb */
        .filter_section::-webkit-scrollbar-thumb:hover {
            background-color: rgba(246, 20, 205, 0.71); /* Change thumb color on hover */
        }


        .search-container {
            background: rgba(255, 255, 255, 0.8);
            /* white with 30% opacity */
            backdrop-filter: blur(5px);
            /* adjust the blur amount as needed */
            z-index: 10 !important;
            border: rgba(255, 255, 255, 0.7) 1px solid;

        }

        .custom-label {

            font-weight: 500;
        }

        .custom-zIndex-11 {
            z-index: 11 !important;
        }

        .customSelect {
            box-shadow: none !important;
            padding-top: 10px;
            padding-bottom: 10px;
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .customSearch label {
            font-size: 15px;

        }

        .customSearch span {
            font-size: 15px;
        }

        .hotel-custom-dropdown {
            position: relative;
            top: 0;
        }

        .hotel-custom-select {
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            cursor: pointer;
            transition: 0.3s;
        }


        .hotel-custom-caret {
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 6px solid black;
            transition: 0.3s;
        }

        .hotel-custom-caret-rotate {
            transform: rotate(180deg);
        }

        .hotel-custom-menu {
            background: white;
            position: absolute;
            top: 4em;
            left: 50%;
            width: 100%;
            transform: translateX(-50%);
            opacity: 0;
            display: none;
            transition: 0.2s;
            z-index: 1;
        }

        .hotel-custom-menu-open {
            display: block;
            opacity: 1;

        }

        .hotel-custom-dropdown input {
            font-size: 15px !important;
            font-weight: 200 !important;
            color: #777;
        }

        .hotel-custom-dropdown input:focus {
            border: 0px solid;
            outline: none;

        }

        span.fa-star {
            display: inline-block;
            color: gray;
        }

        span.checked {
            display: inline-block;
            color: #ffbc00
        }

        .card-bg-img {
            position: relative;
            width: 100%;
            height: 200px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        span.relative.z-0.inline-flex.shadow-sm.rounded-md {
            display: none;
        }

        p.text-sm.text-gray-700.leading-5 {
            display: none;
        }

        #hotel-list {
            max-height: 250px;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 999;
            padding-right: 8px;
            scrollbar-width: thin;
            scrollbar-color: #ccc transparent;
        }


        #hotel-list::-webkit-scrollbar {
            width: 8px;
        }

        #hotel-list::-webkit-scrollbar-track {
            background: transparent;
        }

        #hotel-list::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 4px;
            border: 2px solid transparent;
        }


        #hotel-list::-webkit-scrollbar-thumb:hover {
            background-color: #aaa;
        }


        .list-item {
            display: block;
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        .animate__fadeIn {
            animation: fadeIn 0.3s;
        }

        .animate__fadeOut {
            animation: fadeOut 0.3s forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }

            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        .list-item:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }

        #hotel-list .list-item:last-child {
            border-bottom: none !important;

        }

        .wrapper {
            position: relative;
        }

        .wrapper .container {
            position: relative;
            width: 100%;
            margin-top: 30px;
        }

        input[type="range"] {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            width: 100%;
            outline: none;
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            background-color: transparent;
            pointer-events: none;
        }

        /* Add consistent height to the slider track for proper alignment */
        .slider-track {
            width: 100%;
            height: 5px; /* Ensures the track has a visible height */
            position: absolute;
            margin: auto;
            top: 0;
            bottom: 0;
            left: 0;
            border-radius: 5px;
        }

        input[type="range"]::-webkit-slider-runnable-track {
            -webkit-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-moz-range-track {
            -moz-appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        input[type="range"]::-ms-track {
            appearance: none;
            height: 5px; /* Matches the height of the slider track */
        }

        /* Style for slider thumbs */
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 16px; /* Ensures the thumb is large enough to be clickable */
            width: 16px; /* Matches the thumb's width */
            background-color: #3264fe;
            cursor: pointer;
            margin-top: -5px; /* Aligns the thumb vertically with the track */
            margin-left: -24px; /* Aligns the thumb vertically with the track */
            pointer-events: auto;
            border-radius: 50%;
        }

        input[type="range"]::-moz-range-thumb {
            -webkit-appearance: none;
            height: 16px; /* Same height as the Webkit thumb */
            width: 16px; /* Same width as the Webkit thumb */
            cursor: pointer;
            margin-left: -30px;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        input[type="range"]::-ms-thumb {
            appearance: none;
            height: 16px; /* Matches the thumb size for consistency */
            width: 16px;
            cursor: pointer;
            border-radius: 50%;
            background-color: #3264fe;
            pointer-events: auto;
        }

        /* Active state styling for thumb */
        input[type="range"]:active::-webkit-slider-thumb {
            background-color: #ffffff;
            border: 3px solid #3264fe; /* Adds a border for better feedback on drag */
        }

        #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.6); /* Semi-transparent overlay */
            z-index: 9999; /* Ensures the loader is on top */
            display: flex;
            justify-content: center;
            align-items: center;
            pointer-events: none; /* Prevent blocking interactions with page elements */
            display: none; /* Initially hide the loader */
        }

        #loader.show {
            display: flex; /* Show loader when class "show" is added */
        }

        #status-page {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3; /* Light gray border */
            border-top: 5px solid #3498db; /* Blue spinner color */
            border-radius: 50%; /* Circular shape */
            animation: spin 1s linear infinite; /* Infinite rotation animation */
        }

        .occupancy-btn {
            font-size: 15px;
            font-weight: 300;
            background-color: #fff;
            border: 1px solid #f1f1f1;
            border-radius: 10px;
            padding: 12px 20px;
            color: #777;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
     @vite(['Modules/Hotels/resources/assets/sass/app.scss'], 'build-hotel')
@endsection
@section('content')
<div id="app-hotels">
    <hotels
        :destination="{{ json_encode($data['destination']) }}"
        :dates={{ json_encode([$data['startDate'], $data['endDate']]) }}
        :adults={{ $data['adults'] }}
        :children={{ $data['children'] }}
        :rooms={{ $data['rooms'] }}
        :translations="{{ json_encode([
            'where_to' => __('messages.where_to'),
            'destinations_philippines' => __('messages.destinations_philippines'),
            'search' => __('messages.search'),
            'travel_date' => __('messages.travel_date'),
            'number_of_travellers' => __('messages.number_of_travellers'),
            'adults' => __('messages.adults'),
            'children' => __('messages.children'),
            'room' => __('messages.room'),
            'rooms' => __('messages.rooms'),
            'exclusive_group_rates' => __('messages.exclusive_group_rates'),
            'filter_by' => __('messages.filter_by'),
            'property_type' => __('messages.property_type'),
            'your_budget_per_night' => __('messages.your_budget_per_night'),
            'star_rating' => __('messages.star_rating'),
            'from' => __('messages.from'),
            'to' => __('messages.to'),
            // Hotel Amenities
            'swimming_pool' => __('messages.swimming_pool'),
            'bed_with_pillows_and_bed_linens' => __('messages.bed_with_pillows_and_bed_linens'),
            'nightstands_with_lamps' => __('messages.nightstands_with_lamps'),
            'wifi_access' => __('messages.wifi_access'),
            'desk_with_a_chair' => __('messages.desk_with_a_chair'),
            'closet_or_wardrobe_with_hangers' => __('messages.closet_or_wardrobe_with_hangers'),
            'dresser_or_drawers' => __('messages.dresser_or_drawers'),
            'tv_usually_with_cable_or_satellite_channels' => __('messages.tv_usually_with_cable_or_satellite_channels'),
            'telephone' => __('messages.telephone'),
            'alarm_clock' => __('messages.alarm_clock'),
            'air_conditioning' => __('messages.air_conditioning'),
            'curtains_or_blinds' => __('messages.curtains_or_blinds'),
            'international_power_plugs' => __('messages.international_power_plugs'),
            'in_room_safe_box' => __('messages.in_room_safe_box'),
            'bathroom_basic_amenities' => __('messages.bathroom_basic_amenities'),
            'standard_room_amenities' => __('messages.standard_room_amenities'),
            // Basic Hotel Facilities
            'basic_hotel_facilities' => __('messages.basic_hotel_facilities'),
            'reception_front_desk_24_hour_service_concierge_luggage_storage' => __('messages.reception_front_desk_24_hour_service_concierge_luggage_storage'),
            'lobby' => __('messages.lobby'),
            'elevators_in_multi_story_buildings' => __('messages.elevators_in_multi_story_buildings'),
            'free_wi_fi' => __('messages.free_wi_fi'),
            'parking_on_site_parking_valet_service' => __('messages.parking_on_site_parking_valet_service'),
            'housekeeping_daily_cleaning_linen_change_turndown_service' => __('messages.housekeeping_daily_cleaning_linen_change_turndown_service'),
            'air_condition' => __('messages.air_condition'),
            'flat_screen_television_cable_or_satellite_channels' => __('messages.flat_screen_television_cable_or_satellite_channels'),
            'telephone_in_room_and_at_reception' => __('messages.telephone_in_room_and_at_reception'),
            // Dining and Beverage
            'dining_and_beverage' => __('messages.dining_and_beverage'),
            'restaurant_on_site_dining_with_local_and_international_cuisine' => __('messages.restaurant_on_site_dining_with_local_and_international_cuisine'),
            'bar_lounge_for_drinks_and_casual_socializing' => __('messages.bar_lounge_for_drinks_and_casual_socializing'),
            'room_service_in_room_dining_options' => __('messages.room_service_in_room_dining_options'),
            'cafe_coffee_shop_casual_dining_and_beverages' => __('messages.cafe_coffee_shop_casual_dining_and_beverages'),
            // Alternative key formats with double underscores
            'restaurant__on_site_dining_with_local_and_international_cuisine' => __('messages.restaurant__on_site_dining_with_local_and_international_cuisine'),
            'bar_lounge__for_drinks_and_casual_socializing' => __('messages.bar_lounge__for_drinks_and_casual_socializing'),
            'room_service__in_room_dining_options' => __('messages.room_service__in_room_dining_options'),
            'cafe_coffee_shop__casual_dining_and_beverages' => __('messages.cafe_coffee_shop__casual_dining_and_beverages'),
            // Missing facility categories
            'wellness_and_recreation' => __('messages.wellness_and_recreation'),
            'business_facilities' => __('messages.business_facilities'),
            'family_friendly_amenities' => __('messages.family_friendly_amenities'),
            'additional_services' => __('messages.additional_services'),
            'property_services' => __('messages.property_services'),
            'safety_and_security' => __('messages.safety_and_security'),
            'services_and_conveniences' => __('messages.services_and_conveniences'),
            'getting_around' => __('messages.getting_around'),
            'entertainment' => __('messages.entertainment'),
            'internet_access' => __('messages.internet_access'),
            'for_the_kids' => __('messages.for_the_kids'),
            'cleanliness_and_safety' => __('messages.cleanliness_and_safety'),
            // Additional facility translations
            'rooftop_bar_restaurant__with_views_of_the_city_or_landscape' => __('messages.rooftop_bar_restaurant__with_views_of_the_city_or_landscape'),
            'poolside_bar' => __('messages.poolside_bar'),
            'coffee_shop_cafe' => __('messages.coffee_shop_cafe'),
            'room_service_24_7' => __('messages.room_service_24_7'),
            'minibar_in_room' => __('messages.minibar_in_room'),
            'vending_machines' => __('messages.vending_machines'),
            'restaurant' => __('messages.restaurant'),
            'bar' => __('messages.bar'),
            'cafe' => __('messages.cafe'),
            'room_service' => __('messages.room_service'),
            'minibar' => __('messages.minibar'),
            'healthy_and_recreation' => __('messages.healthy_and_recreation'),
            // Specific wellness and recreation facilities
            'swimming_pool__outdoor_or_indoor_pools_sometimes_with_a_poolside_bar' => __('messages.swimming_pool__outdoor_or_indoor_pools_sometimes_with_a_poolside_bar'),
            'fitness_center_gym__equipped_with_exercise_machines_and_weights' => __('messages.fitness_center_gym__equipped_with_exercise_machines_and_weights'),
            'spa_massage_services__various_treatments_sauna_steam_room' => __('messages.spa_massage_services__various_treatments_sauna_steam_room'),
            'jacuzzi_hot_tub' => __('messages.jacuzzi_hot_tub'),
            // Alternative formats
            'swimming_pool_outdoor_or_indoor_pools_sometimes_with_a_poolside_bar' => __('messages.swimming_pool_outdoor_or_indoor_pools_sometimes_with_a_poolside_bar'),
            'fitness_center_gym_equipped_with_exercise_machines_and_weights' => __('messages.fitness_center_gym_equipped_with_exercise_machines_and_weights'),
            'spa_massage_services_various_treatments_sauna_steam_room' => __('messages.spa_massage_services_various_treatments_sauna_steam_room'),
            // Business facilities
            'business_center__computers_printers_and_other_office_services' => __('messages.business_center__computers_printers_and_other_office_services'),
            'meeting_rooms__equipped_with_audiovisual_technology' => __('messages.meeting_rooms__equipped_with_audiovisual_technology'),
            'conference_halls__for_larger_events_and_seminars' => __('messages.conference_halls__for_larger_events_and_seminars'),
            // Alternative formats
            'business_center_computers_printers_and_other_office_services' => __('messages.business_center_computers_printers_and_other_office_services'),
            'meeting_rooms_equipped_with_audiovisual_technology' => __('messages.meeting_rooms_equipped_with_audiovisual_technology'),
            'conference_halls_for_larger_events_and_seminars' => __('messages.conference_halls_for_larger_events_and_seminars'),
            // Family-friendly amenities
            'kids_club__activities_and_entertainment_for_children' => __('messages.kids_club__activities_and_entertainment_for_children'),
            'childcare_services__babysitting_or_nanny_services' => __('messages.childcare_services__babysitting_or_nanny_services'),
            'family_rooms__larger_rooms_or_suites_for_families' => __('messages.family_rooms__larger_rooms_or_suites_for_families'),
            // Alternative formats
            'kids_club_activities_and_entertainment_for_children' => __('messages.kids_club_activities_and_entertainment_for_children'),
            'childcare_services_babysitting_or_nanny_services' => __('messages.childcare_services_babysitting_or_nanny_services'),
            'family_rooms_larger_rooms_or_suites_for_families' => __('messages.family_rooms_larger_rooms_or_suites_for_families'),
            // Additional services
            'laundry_services__washing_drying_and_ironing' => __('messages.laundry_services__washing_drying_and_ironing'),
            'airport_shuttle__transportation_to_and_from_the_airport' => __('messages.airport_shuttle__transportation_to_and_from_the_airport'),
            'tours_and_travel_desk__assistance_with_sightseeing_and_booking_tours' => __('messages.tours_and_travel_desk__assistance_with_sightseeing_and_booking_tours'),
            'currency_exchange__for_international_travelers' => __('messages.currency_exchange__for_international_travelers'),
            'dry_cleaning__professional_cleaning_services' => __('messages.dry_cleaning__professional_cleaning_services'),
            'wheelchair_access__ramps_elevators_accessible_rooms' => __('messages.wheelchair_access__ramps_elevators_accessible_rooms'),
            'accessible_bathrooms__grab_bars_and_roll_in_showers' => __('messages.accessible_bathrooms__grab_bars_and_roll_in_showers'),
            // Alternative formats
            'laundry_services_washing_drying_and_ironing' => __('messages.laundry_services_washing_drying_and_ironing'),
            'airport_shuttle_transportation_to_and_from_the_airport' => __('messages.airport_shuttle_transportation_to_and_from_the_airport'),
            'tours_and_travel_desk_assistance_with_sightseeing_and_booking_tours' => __('messages.tours_and_travel_desk_assistance_with_sightseeing_and_booking_tours'),
            'currency_exchange_for_international_travelers' => __('messages.currency_exchange_for_international_travelers'),
            'dry_cleaning_professional_cleaning_services' => __('messages.dry_cleaning_professional_cleaning_services'),
            'wheelchair_access_ramps_elevators_accessible_rooms' => __('messages.wheelchair_access_ramps_elevators_accessible_rooms'),
            'accessible_bathrooms_grab_bars_and_roll_in_showers' => __('messages.accessible_bathrooms_grab_bars_and_roll_in_showers'),
            // Property Services
            'adult_only_property' => __('messages.adult_only_property'),
            'couples_only' => __('messages.couples_only'),
            'exterior_corridor' => __('messages.exterior_corridor'),
            'private_beach' => __('messages.private_beach'),
            'interior_corridor' => __('messages.interior_corridor'),
            'covid_19_safe' => __('messages.covid_19_safe'),
            'airport_transfer' => __('messages.airport_transfer'),
            'pet_friendly' => __('messages.pet_friendly'),
            'no_smoking' => __('messages.no_smoking'),
            'non_smoking_rooms' => __('messages.non_smoking_rooms'),
            'twenty_four_hour_security' => __('messages.twenty_four_hour_security'),
            'secure_parking' => __('messages.secure_parking'),
            'cctv_in_common_areas' => __('messages.cctv_in_common_areas'),
            'twenty_four_hour_check_in' => __('messages.twenty_four_hour_check_in'),
            'express_check_in_check_out' => __('messages.express_check_in_check_out'),
            'contactless_check_in_check_out' => __('messages.contactless_check_in_check_out'),
            'early_check_in_available' => __('messages.early_check_in_available'),
            'late_check_out_available' => __('messages.late_check_out_available'),
            // Safety and Security
            'in_room_safe_for_valuables' => __('messages.in_room_safe_for_valuables'),
            'twenty_four_hour_security_surveillance_and_security_personnel' => __('messages.twenty_four_hour_security_surveillance_and_security_personnel'),
            'smoke_detectors_for_fire_safety' => __('messages.smoke_detectors_for_fire_safety'),
            'unique_or_luxurious_additions' => __('messages.unique_or_luxurious_additions'),
            'private_beach_access_for_coastal_properties' => __('messages.private_beach_access_for_coastal_properties'),
            'golf_course_on_site_or_nearby' => __('messages.golf_course_on_site_or_nearby'),
            'rooftop_bar_restaurant_with_views_of_the_city_or_landscape' => __('messages.rooftop_bar_restaurant_with_views_of_the_city_or_landscape'),
            'helipad_for_helicopter_arrivals' => __('messages.helipad_for_helicopter_arrivals'),
            'in_room_safe' => __('messages.in_room_safe'),
            'smoke_detectors' => __('messages.smoke_detectors'),
            'private_beach_access' => __('messages.private_beach_access'),
            'golf_course' => __('messages.golf_course'),
            'rooftop_bar_restaurant' => __('messages.rooftop_bar_restaurant'),
            'helipad' => __('messages.helipad'),
            
            // Services and Conveniences amenities
            'elevator' => __('messages.elevator'),
            'facilities_for_disabled_guests' => __('messages.facilities_for_disabled_guests'),
            'contactless_check_in_check_out' => __('messages.contactless_check_in_check_out'),
            'food_delivery' => __('messages.food_delivery'),
            'chapel' => __('messages.chapel'),
            'shrine' => __('messages.shrine'),
            'convenience_store' => __('messages.convenience_store'),
            'daily_housekeeping' => __('messages.daily_housekeeping'),
            'fireplace' => __('messages.fireplace'),
            'gift_souvenir_shop' => __('messages.gift_souvenir_shop'),
            'infirmary' => __('messages.infirmary'),
            'laundromat' => __('messages.laundromat'),
            'postal_service' => __('messages.postal_service'),
            'luggage_storage_setting' => __('messages.luggage_storage_setting'),
            'laundry_service' => __('messages.laundry_service'),
            'dry_cleaning' => __('messages.dry_cleaning'),
            'concierge' => __('messages.concierge'),
            'safety_deposit_boxes' => __('messages.safety_deposit_boxes'),
            'library' => __('messages.library'),
            'cash_withdrawal' => __('messages.cash_withdrawal'),
            'currency_exchange' => __('messages.currency_exchange'),
            'salon' => __('messages.salon'),
            'shops' => __('messages.shops'),
            'smoking_area' => __('messages.smoking_area'),
            'lockers' => __('messages.lockers'),
            'doorman' => __('messages.doorman'),
            'smoke_free_property' => __('messages.smoke_free_property'),
            'xerox_fax_in_business_center' => __('messages.xerox_fax_in_business_center'),
            'grooming_service' => __('messages.grooming_service'),
            'meeting_banquet_facilities' => __('messages.meeting_banquet_facilities'),
            'ironing_service' => __('messages.ironing_service'),
            'terrace' => __('messages.terrace'),
            'invoice_provided' => __('messages.invoice_provided'),
            'air_conditioning_in_public_area' => __('messages.air_conditioning_in_public_area'),
            'heating_in_public_area' => __('messages.heating_in_public_area'),
            'on_site_event_hosting' => __('messages.on_site_event_hosting'),
            'beam_projector' => __('messages.beam_projector'),
            'essential_condiments' => __('messages.essential_condiments'),
            
            // Getting Around amenities
            'car_power_charging_station' => __('messages.car_power_charging_station'),
            'taxi_service' => __('messages.taxi_service'),
            'car_park' => __('messages.car_park'),
            'valet_parking' => __('messages.valet_parking'),
            'rental_car' => __('messages.rental_car'),
            'shuttle_service' => __('messages.shuttle_service'),
            'car_park_on_site' => __('messages.car_park_on_site'),
            'car_park_nearby' => __('messages.car_park_nearby'),
            'car_park_free_of_charge' => __('messages.car_park_free_of_charge'),
            'car_park_charges_apply' => __('messages.car_park_charges_apply'),
            'bicycle_parking' => __('messages.bicycle_parking'),
            
            // Entertainment amenities
            'entertainment' => __('messages.entertainment'),
            'ticket_services' => __('messages.ticket_services'),
            'casino' => __('messages.casino'),
            'tours' => __('messages.tours'),
            'nightclub' => __('messages.nightclub'),
            'beach' => __('messages.beach'),
            'hammam' => __('messages.hammam'),
            'body_scrub' => __('messages.body_scrub'),
            'body_wrap' => __('messages.body_wrap'),
            'foot_bath' => __('messages.foot_bath'),
            'on_site_activity' => __('messages.on_site_activity'),
            'on_site_entertainment' => __('messages.on_site_entertainment'),
            'pub_crawl' => __('messages.pub_crawl'),
            'private_bbq_facilities' => __('messages.private_bbq_facilities'),
            'hinoki_bath' => __('messages.hinoki_bath'),
            'massage_chair' => __('messages.massage_chair'),
            'massage_bed' => __('messages.massage_bed'),
            'jokgu_field' => __('messages.jokgu_field'),
            'korean_sauna' => __('messages.korean_sauna'),
            'complimentary_movies' => __('messages.complimentary_movies'),
            'glamping' => __('messages.glamping'),
            'in_room_computer' => __('messages.in_room_computer'),
            
            // Internet Access amenities
            'internet_access' => __('messages.internet_access'),
            'free_wifi_in_all_rooms' => __('messages.free_wifi_in_all_rooms'),
            'wifi_portable_rental' => __('messages.wifi_portable_rental'),
            'wifi_in_public_areas' => __('messages.wifi_in_public_areas'),
            'internet_lan' => __('messages.internet_lan'),
            'internet_services' => __('messages.internet_services'),
            
            // Kids Zone amenities
            'kids_zone' => __('messages.kids_zone'),
            'kids_meal' => __('messages.kids_meal'),
            'kids_safety_features' => __('messages.kids_safety_features'),
            'family_room' => __('messages.family_room'),
            'babysitting_service' => __('messages.babysitting_service'),
            'kids_facilities' => __('messages.kids_facilities'),
            'kids_club' => __('messages.kids_club'),
            'kids_playground' => __('messages.kids_playground'),
            'childcare' => __('messages.childcare'),
            'children_activities' => __('messages.children_activities'),
            'kids_pool' => __('messages.kids_pool'),
            
            // Cleanliness and Safety amenities
            'cleanliness_and_safety' => __('messages.cleanliness_and_safety'),
            'daily_disinfection_in_common_areas' => __('messages.daily_disinfection_in_common_areas'),
            'protective_screens_in_common_areas' => __('messages.protective_screens_in_common_areas'),
            'physical_distancing_of_at_least_1_meter' => __('messages.physical_distancing_of_at_least_1_meter'),
            'first_aid_kit' => __('messages.first_aid_kit'),
            'free_face_masks' => __('messages.free_face_masks'),
            'hand_sanitizer' => __('messages.hand_sanitizer'),
            'face_coverings_on_staff' => __('messages.face_coverings_on_staff'),
            'hygiene_certification' => __('messages.hygiene_certification'),
            'sterilizing_equipment' => __('messages.sterilizing_equipment'),
            'staff_trained_in_safety_protocol' => __('messages.staff_trained_in_safety_protocol'),
            'safe_dining_setup' => __('messages.safe_dining_setup'),
            'body_thermometer' => __('messages.body_thermometer'),
            'doctor_nurse_on_call' => __('messages.doctor_nurse_on_call'),
            'temperature_check_for_guests_and_staff' => __('messages.temperature_check_for_guests_and_staff'),
            'daily_disinfection_in_all_rooms' => __('messages.daily_disinfection_in_all_rooms'),
            'sanitized_kitchen_and_tableware_items' => __('messages.sanitized_kitchen_and_tableware_items'),
            'breakfast_takeaway_service' => __('messages.breakfast_takeaway_service'),
            'individually_wrapped_food_options' => __('messages.individually_wrapped_food_options'),
            'hot_water_linen_and_laundry_washing' => __('messages.hot_water_linen_and_laundry_washing'),
            'shared_stationery_removed' => __('messages.shared_stationery_removed'),
            'cashless_payment_service' => __('messages.cashless_payment_service'),
            'hotel_room_service_app' => __('messages.hotel_room_service_app'),
            'anti_viral_cleaning_products' => __('messages.anti_viral_cleaning_products'),
            'rooms_sanitized_between_stays' => __('messages.rooms_sanitized_between_stays'),
            'professional_grade_sanitizing_services' => __('messages.professional_grade_sanitizing_services'),
            'room_sanitization_opt_out_available' => __('messages.room_sanitization_opt_out_available'),
            'breakfast_in_room' => __('messages.breakfast_in_room'),
            'guest_rooms_seal_after_sanitization' => __('messages.guest_rooms_seal_after_sanitization'),
            
            // Property types
            'hotel' => __('messages.hotel'),
            'resort' => __('messages.resort'),
            'airbnb' => __('messages.airbnb'),
            
            // Reception/Front Desk with storage-setting
            'reception_front_desk_24_hour_service_concierge_luggage_storage_setting' => __('messages.reception_front_desk_24_hour_service_concierge_luggage_storage_setting'),
            
            // Loading states
            'loading' => __('messages.loading'),
            'searching_hotels_please_wait' => __('messages.searching_hotels_please_wait'),
            'no_available_rooms_found' => __('messages.no_available_rooms_found'),
            
            // Listing display
            'from' => __('messages.from'),
            'per_night' => __('messages.per_night'),
            'star_property' => __('messages.star_property'),
            'pts' => __('messages.pts'),
            
            // Country names
            'indonesia' => __('messages.indonesia'),
            'philippines' => __('messages.philippines'),
            'singapore' => __('messages.singapore'),
            'thailand' => __('messages.thailand'),
            'malaysia' => __('messages.malaysia'),
            'vietnam' => __('messages.vietnam'),
            'singapore_city' => __('messages.singapore_city'),
            
            // Major Southeast Asian cities
            'manila' => __('messages.manila'),
            'city_of_manila' => __('messages.city_of_manila'),
            'cebu' => __('messages.cebu'),
            'davao' => __('messages.davao'),
            'boracay' => __('messages.boracay'),
            'palawan' => __('messages.palawan'),
            'baguio' => __('messages.baguio'),
            'malay' => __('messages.malay'),
            'bangkok' => __('messages.bangkok'),
            'phuket' => __('messages.phuket'),
            'chiang_mai' => __('messages.chiang_mai'),
            'pattaya' => __('messages.pattaya'),
            'jakarta' => __('messages.jakarta'),
            'bali' => __('messages.bali'),
            'yogyakarta' => __('messages.yogyakarta'),
            'ubud' => __('messages.ubud'),
            'kuala_lumpur' => __('messages.kuala_lumpur'),
            'penang' => __('messages.penang'),
            'langkawi' => __('messages.langkawi'),
            'ho_chi_minh_city' => __('messages.ho_chi_minh_city'),
            'hanoi' => __('messages.hanoi'),
            'da_nang' => __('messages.da_nang'),
            'hoi_an' => __('messages.hoi_an'),
            
            // Hotel Names
            'masaya_hotel' => __('messages.masaya_hotel'),
            'henann_crystal_sand' => __('messages.henann_crystal_sand'),
            'henann_crystal_sands_resort' => __('messages.henann_crystal_sands_resort'),
            'samabe_bali_suites_villas' => __('messages.samabe_bali_suites_villas'),
            'ayodya_hotel' => __('messages.ayodya_hotel'),
            'bintang_bali_resort' => __('messages.bintang_bali_resort'),
        ]) }}"
    />
</div>

@endsection

@section('customPageJS')
    @vite(['Modules/Hotels/resources/assets/js/app.js'], 'build-hotel')
@endsection
