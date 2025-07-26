<template>
	<div class="w-100 bg-white border rounded" style="z-index: 1">
		<div class="w-100 p-3 border-b">
			<div class="custom-font-h1 text-start">{{ props.translations.filter_by || 'Filter by:' }}</div>
		</div>

		<!-- Property Type -->
		<div class="w-100 p-3 border-b">
			<Section v-if="propertyTypes.some(p => p.count > 0)" :title="props.translations.property_type || 'Property Type'" class="custom-font-h2 text-start">
				<div class="mt-2">
					<div class="d-flex flex-column gap-3">
						<div v-for="property in propertyTypes" :key="property.id" >
							<div v-if="property.count > 0" class="d-flex align-items-center gap-2">
								<Checkbox
									v-model="selectedPropertyTypes"
									:value="property.id"
									:disabled="loading"
									@change="searchHotels(true)"
								/>
								<small>{{ translatePropertyType(property.name) }}</small>
								<span class="ms-auto">{{ property.count }}</span>
							</div>
						</div>
					</div>
				</div>
			</Section>
		</div>
	
		<!-- BUDGET  -->
		<div class="w-100 p-3 border-b">
			<div class="custom-font-h2 text-start">{{ props.translations.your_budget_per_night }}</div>
			<div class="mt-2">
				<div class="wrapper">
					<div class="container">
						<div class="slider-track" :style="sliderTrackStyle"></div>
						<input
							type="range"
							min="0"
							:max="sliderMaxValue"
							step="1"
							v-model="minSliderValue"
							@mouseup="handleSliderRelease"
						/>
						<input
							type="range"
							min="0"
							:max="sliderMaxValue"
							step="1"
							v-model="maxSliderValue"
							@mouseup="handleSliderRelease"
						/>
					</div>
				</div>
			</div>
			<div class="mt-6 px-2 row">
				<div class="filter-price-boxes col-md-5 px-1">
					<label class="block custom-font-h2 text-start">MIN</label>
					<div class="price-display-box d-flex justify-content-between align-items-center">
						<span class="text-start">{{ currencysign }}</span>
						<input 
							type="number"
							v-model="minSliderValue"
							style="text-align: right;"
							@blur="searchHotels(true)"
						/>
					</div>
				</div>
				<div class="filter-price-boxes col-md-2 items-center justify-center">
					<label class="block custom-font-h2 text-start">&nbsp;</label>
					<span class="text-xl font-bold">&ndash;</span>
				</div>
				<div class="filter-price-boxes col-md-5 px-1">
					<label class="block custom-font-h2 text-start">MAX</label>
					<div class="price-display-box d-flex justify-content-between align-items-center">
						<span class="text-start">{{ currencysign }}</span>
						<input 
							type="number"
							v-model="maxSliderValue"
							style="text-align: right;"
							@blur="searchHotels(true)"
						/>
					</div>
				</div>
			</div>
		</div>
		<!-- Star Rating -->
		<div class="w-100 p-3 border-b">
			<Section :title="props.translations.star_rating || 'Star Rating'" class="custom-font-h2 text-start">
				<div class="mt-2">
					<div v-for="i in 5" :key="i" class="d-flex gap-2 mb-1">
						<Checkbox v-model="selectedRatings" :value="i" :disabled="loading" @change="searchHotels(true)" />
						<div>
							<span v-for="j in 5" :key="j" class="fa fa-star" :class="{ 'checked': i >= j }"></span>
						</div>
					</div>
				</div>
			</Section>
		</div>

		<!-- Hotel Amenities -->
		<div v-for="category in facilities" :key="category.id">
			<div class="w-100 p-3 border-b"   v-if="category.facility.some(p => p.count > 0)">
				<Section :title="translateFacilityCategory(category.category)" class="custom-font-h2 text-start" :has-show-all-button="true">
					<div class="d-flex flex-column gap-3">
						<div v-for="facility in category.facility" :key="facility.id">
							<!-- Facility -->
							<div  v-if="facility.count > 0" class="d-flex align-items-start gap-2">
								<Checkbox 
									v-model="selectedFacilities" 
									:value="facility.id" 
									:disabled="loading" 
									@change="searchHotels(true)"
								/>
								<small>{{ translateFacilityName(facility.facility) }}</small>
								<span class="ms-auto">{{ facility.count }}</span>
							</div>
						</div>
					</div>
				</Section>
			</div>
		</div>
	</div>
</template>

<script setup>
	import { ref, computed, watch, onMounted } from 'vue'
	import useState from '../../../../store/useState';
	import Section from './Section.vue';

	// Define props to receive translations
	const props = defineProps({
		translations: {
			type: Object,
			default: () => ({})
		}
	});

	const {
		loading,
		propertyTypes,
		selectedRatings,
		facilities,
		selectedPropertyTypes,
		priceRange,
		currencysign,
		selectedFacilities,
		searchHotels,
	} = useState();
	
	const minSliderValue = ref(0);
	const maxSliderValue = ref(0);
	const sliderMaxValue = ref(0)
	let start  = true;
	watch(priceRange, (newRange) => {
		if (!newRange || newRange.length !== 2) return;
		if(maxSliderValue.value == 0){
			maxSliderValue.value = newRange[1];
			sliderMaxValue.value = newRange[1];
		}
	}, { immediate: true });

	
	const minGap = 0

	// Computed percentage values for gradient
	const percent1 = computed(() => (minSliderValue.value / sliderMaxValue.value) * 100);
	const percent2 = computed(() => (maxSliderValue.value / sliderMaxValue.value) * 100);

	// Computed background style for slider track
	const sliderTrackStyle = computed(() => {
		return {
			background: `linear-gradient(to right, #dadae5 ${percent1.value}%, #3264fe ${percent1.value}%, #3264fe ${percent2.value}%, #dadae5 ${percent2.value}%)`
		}
	})

	
	watch(minSliderValue, (newVal) => {
	if (maxSliderValue.value - newVal <= minGap) {
		minSliderValue.value = maxSliderValue.value - minGap
	}
		priceRange.value = [minSliderValue.value, maxSliderValue.value];

	})

	watch(maxSliderValue, (newVal) => {
		if (newVal - minSliderValue.value <= minGap) {
			maxSliderValue.value = minSliderValue.value + minGap
		}
		priceRange.value = [minSliderValue.value, maxSliderValue.value];
		if(start){
			handleSliderRelease();
			start = false
		}
	})

	// Optional: Auto-trigger search when max is released (use @mouseup)
	function handleSliderRelease() {
		searchHotels(true)
	}

	// Method to translate facility names
	const translateFacilityName = (facilityName) => {
		if (!facilityName) return '';
		
		// First, check for specific mappings for database values
		const specificFacilityMappings = {
			'Restaurant: On-site dining with local and international cuisine.': 'restaurant__on_site_dining_with_local_and_international_cuisine',
			'Bar/Lounge: For drinks and casual socializing.': 'bar_lounge__for_drinks_and_casual_socializing',
			'Room Service: In-room dining options.': 'room_service__in_room_dining_options',
			'Cafe/Coffee Shop: Casual dining and beverages.': 'cafe_coffee_shop__casual_dining_and_beverages',
			'Rooftop Bar/Restaurant: With views of the city or landscape.': 'rooftop_bar_restaurant__with_views_of_the_city_or_landscape',
			'Poolside Bar': 'poolside_bar',
			'Coffee Shop/Cafe': 'coffee_shop_cafe',
			'Room Service (24/7)': 'room_service_24_7',
			'Minibar in Room': 'minibar_in_room',
			'Vending Machines': 'vending_machines',
			'Restaurant': 'restaurant',
			'Bar': 'bar',
			'Cafe': 'cafe',
			'Room Service': 'room_service',
			'Minibar': 'minibar',
			// Wellness and recreation facilities
			'Swimming Pool: Outdoor or indoor pools, sometimes with a poolside bar.': 'swimming_pool__outdoor_or_indoor_pools_sometimes_with_a_poolside_bar',
			'Fitness Center/Gym: Equipped with exercise machines and weights.': 'fitness_center_gym__equipped_with_exercise_machines_and_weights',
			'Spa/Massage Services: Various treatments, sauna, steam room.': 'spa_massage_services__various_treatments_sauna_steam_room',
			'Jacuzzi/Hot Tub': 'jacuzzi_hot_tub',
			// Business facilities
			'Business Center: Computers, printers, and other office services.': 'business_center__computers_printers_and_other_office_services',
			'Meeting Rooms: Equipped with audiovisual technology.': 'meeting_rooms__equipped_with_audiovisual_technology',
			'Conference Halls: For larger events and seminars.': 'conference_halls__for_larger_events_and_seminars',
			// Family-friendly amenities
			'Kids Club: Activities and entertainment for children.': 'kids_club__activities_and_entertainment_for_children',
			'Childcare Services: Babysitting or nanny services.': 'childcare_services__babysitting_or_nanny_services',
			'Family Rooms: Larger rooms or suites for families.': 'family_rooms__larger_rooms_or_suites_for_families',
			// Additional services
			'Laundry Services: Washing, drying, and ironing.': 'laundry_services__washing_drying_and_ironing',
			'Airport Shuttle: Transportation to and from the airport.': 'airport_shuttle__transportation_to_and_from_the_airport',
			'Tours and Travel Desk: Assistance with sightseeing and booking tours.': 'tours_and_travel_desk__assistance_with_sightseeing_and_booking_tours',
			'Currency Exchange: For international travelers.': 'currency_exchange__for_international_travelers',
			'Dry Cleaning: Professional cleaning services.': 'dry_cleaning__professional_cleaning_services',
			'Wheelchair Access: Ramps, elevators, accessible rooms.': 'wheelchair_access__ramps_elevators_accessible_rooms',
			'Accessible Bathrooms: Grab bars and roll-in showers.': 'accessible_bathrooms__grab_bars_and_roll_in_showers',
			// Property Services amenities
			'Adult-only property': 'adult_only_property',
			'Couples only': 'couples_only',
			'Exterior-corridor': 'exterior_corridor',
			'Security [24-hour]': 'twenty_four_hour_security',
			'Check-in/out [private]': 'contactless_check_in_check_out',
			'Front desk [24-hour]': 'twenty_four_hour_check_in',
			'Check-in/out [express]': 'express_check_in_check_out',
			'Pets allowed': 'pet_friendly',
			'Check-in [24-hour]': 'twenty_four_hour_check_in',
			'Buzzer/wireless intercom': 'secure_parking',
			'Dog-friendly': 'pet_friendly',
			'Cat-friendly': 'pet_friendly',
			'Pet-friendly [charges apply]': 'pet_friendly',
			'Pets allowed for free': 'pet_friendly',
			'Safety/security feature': 'twenty_four_hour_security',
			'Allergy-free rooms': 'non_smoking_rooms',
			'Soundproof rooms': 'non_smoking_rooms',
			'CCTV outside property': 'cctv_in_common_areas',
			'CCTV in common areas': 'cctv_in_common_areas',
			'Smoke alarms': 'no_smoking',
			'Fire extinguisher': 'twenty_four_hour_security',
			'Non-smoking rooms': 'non_smoking_rooms',
			'Pet facilities': 'pet_friendly',
			'Litter boxes': 'pet_friendly',
			'Off-leash areas': 'pet_friendly',
			'Pet-sitting services': 'pet_friendly',
			'Pet grooming services': 'pet_friendly',
			'Service animals are welcome': 'pet_friendly',
			'Pet bowls': 'pet_friendly',
			'Café design room': 'cafe',
			'Couple\'s room': 'couples_only',
			'Mirrored room': 'non_smoking_rooms',
			'Nightclub design room': 'non_smoking_rooms',
			'Party design room': 'non_smoking_rooms',
			'Princess design room': 'non_smoking_rooms',
			'Women-only property': 'adult_only_property',
			'Duplex room': 'non_smoking_rooms',
			'Entire home': 'non_smoking_rooms',
			'Hotel chain': 'non_smoking_rooms',
			'Proposal spot': 'couples_only',
			'Filming locations': 'non_smoking_rooms',
			'Private Beach': 'private_beach',
			'Interior-corridor': 'interior_corridor',
			'COVID-19 Safe': 'covid_19_safe',
			'Airport Transfer': 'airport_transfer',
			'No Smoking': 'no_smoking',
			'Secure Parking': 'secure_parking',
			'Early Check-in Available': 'early_check_in_available',
			'Late Check-out Available': 'late_check_out_available',
			// Safety and Security amenities
			'In-Room Safe: For valuables.': 'in_room_safe_for_valuables',
			'24-Hour Security: Surveillance and security personnel.': 'twenty_four_hour_security_surveillance_and_security_personnel',
			'Smoke Detectors: For fire safety.': 'smoke_detectors_for_fire_safety',
			'Unique or Luxurious Additions': 'unique_or_luxurious_additions',
			'Private Beach Access: For coastal properties.': 'private_beach_access_for_coastal_properties',
			'Golf Course: On-site or nearby.': 'golf_course_on_site_or_nearby',
			'天台酒吧/餐廳：可欣賞城市或風景': 'rooftop_bar_restaurant_with_views_of_the_city_or_landscape',
			'Helipad: For helicopter arrivals.': 'helipad_for_helicopter_arrivals',
			'In-Room Safe': 'in_room_safe',
			'24-Hour Security': 'twenty_four_hour_security',
			'Smoke Detectors': 'smoke_detectors',
			'Private Beach Access': 'private_beach_access',
			'Golf Course': 'golf_course',
			'Rooftop Bar/Restaurant': 'rooftop_bar_restaurant',
			'Helipad': 'helipad',

			// Services and Conveniences amenities
			'Elevator': 'elevator',
			'Facilities for disabled guests': 'facilities_for_disabled_guests',
			'Contactless check-in/out': 'contactless_check_in_check_out',
			'Food delivery': 'food_delivery',
			'Chapel': 'chapel',
			'Shrine': 'shrine',
			'Convenience store': 'convenience_store',
			'Daily housekeeping': 'daily_housekeeping',
			'Fireplace': 'fireplace',
			'Gift/souvenir shop': 'gift_souvenir_shop',
			'Infirmary': 'infirmary',
			'Laundromat': 'laundromat',
			'Postal service': 'postal_service',
			'Luggage storage-setting': 'luggage_storage_setting',
			'Laundry service': 'laundry_service',
			'Dry cleaning': 'dry_cleaning',
			'Concierge': 'concierge',
			'Safety deposit boxes': 'safety_deposit_boxes',
			'Library': 'library',
			'Cash withdrawal': 'cash_withdrawal',
			'Currency exchange': 'currency_exchange',
			'Salon': 'salon',
			'Shops': 'shops',
			'Smoking area': 'smoking_area',
			'Lockers': 'lockers',
			'Doorman': 'doorman',
			'Smoke-free property': 'smoke_free_property',
			'Xerox/fax in business center': 'xerox_fax_in_business_center',
			'Grooming service': 'grooming_service',
			'Meeting/banquet facilities': 'meeting_banquet_facilities',
			'Ironing service': 'ironing_service',
			'Terrace': 'terrace',
			'Invoice provided': 'invoice_provided',
			'Air conditioning in public area': 'air_conditioning_in_public_area',
			'Heating in public area': 'heating_in_public_area',
			'On-site event hosting': 'on_site_event_hosting',
			'Beam projector': 'beam_projector',
			'Essential condiments': 'essential_condiments',
			'服務與便利': 'services_and_conveniences',
			'服务与便利': 'services_and_conveniences',
			'Services and Conveniences': 'services_and_conveniences',
			
			// Getting Around amenities
			'Car power charging station': 'car_power_charging_station',
			'Taxi service': 'taxi_service',
			'Car park': 'car_park',
			'Valet parking': 'valet_parking',
			'Airport transfer': 'airport_transfer',
			'Rental car': 'rental_car',
			'Shuttle service': 'shuttle_service',
			'Car park [on-site]': 'car_park_on_site',
			'Car park [nearby]': 'car_park_nearby',
			'Car park [free of charge]': 'car_park_free_of_charge',
			'Car park [charges apply]': 'car_park_charges_apply',
			'Bicycle parking': 'bicycle_parking',
			'交通便利': 'getting_around',
			'交通便利': 'getting_around',
			'Getting Around': 'getting_around',
			
			// Entertainment amenities
			'Ticket services': 'ticket_services',
			'Casino': 'casino',
			'Tours': 'tours',
			'Nightclub': 'nightclub',
			'Beach': 'beach',
			'Hammam': 'hammam',
			'Body scrub': 'body_scrub',
			'Body wrap': 'body_wrap',
			'Foot bath': 'foot_bath',
			'On-site activity': 'on_site_activity',
			'on-site entertainment': 'on_site_entertainment',
			'Pub crawl': 'pub_crawl',
			'Private BBQ facilities': 'private_bbq_facilities',
			'Hinoki bath': 'hinoki_bath',
			'Massage chair': 'massage_chair',
			'Massage bed': 'massage_bed',
			'Jokgu field': 'jokgu_field',
			'Korean sauna': 'korean_sauna',
			'Complimentary movies': 'complimentary_movies',
			'Glamping': 'glamping',
			'In-room computer': 'in_room_computer',
			'娛樂': 'entertainment',
			'娱乐': 'entertainment',
			'Entertainment': 'entertainment',
			
			// Internet Access amenities
			'Free Wi-Fi in all rooms!': 'free_wifi_in_all_rooms',
			'Wi-Fi [portable rental]': 'wifi_portable_rental',
			'Wi-Fi in public areas': 'wifi_in_public_areas',
			'Internet [LAN]': 'internet_lan',
			'Internet services': 'internet_services',
			'網路接入': 'internet_access',
			'网络接入': 'internet_access',
			'Internet Access': 'internet_access',
			
			// Kids Zone amenities
			'Kids meal': 'kids_meal',
			'Kids safety features': 'kids_safety_features',
			'Family room': 'family_room',
			'Babysitting service': 'babysitting_service',
			'Kids facilities': 'kids_facilities',
			'Kids Club': 'kids_club',
			'Kids Playground': 'kids_playground',
			'Childcare': 'childcare',
			'Children Activities': 'children_activities',
			'Kids Pool': 'kids_pool',
			'兒童餐': 'kids_meal',
			'儿童餐': 'kids_meal',
			'兒童安全設施': 'kids_safety_features',
			'儿童安全设施': 'kids_safety_features',
			'家庭房': 'family_room',
			'保姆服務': 'babysitting_service',
			'保姆服务': 'babysitting_service',
			'兒童設施': 'kids_facilities',
			'儿童设施': 'kids_facilities',
			'兒童專區': 'kids_zone',
			'儿童专区': 'kids_zone',
			'Kids Zone': 'kids_zone',
			
			// Cleanliness and Safety amenities
			'Daily disinfection in common areas': 'daily_disinfection_in_common_areas',
			'Protective screens in common areas': 'protective_screens_in_common_areas',
			'Physical distancing of at least 1 meter': 'physical_distancing_of_at_least_1_meter',
			'First aid kit': 'first_aid_kit',
			'Free face masks': 'free_face_masks',
			'Hand sanitizer': 'hand_sanitizer',
			'Face coverings on staff': 'face_coverings_on_staff',
			'Hygiene certification': 'hygiene_certification',
			'Sterilizing equipment': 'sterilizing_equipment',
			'Staff trained in safety protocol': 'staff_trained_in_safety_protocol',
			'Safe dining setup': 'safe_dining_setup',
			'Body thermometer': 'body_thermometer',
			'Doctor/nurse on call': 'doctor_nurse_on_call',
			'Temperature check for guests and staff': 'temperature_check_for_guests_and_staff',
			'Daily disinfection in all rooms': 'daily_disinfection_in_all_rooms',
			'Sanitized kitchen and tableware items': 'sanitized_kitchen_and_tableware_items',
			'Breakfast takeaway service': 'breakfast_takeaway_service',
			'Individually-wrapped food options': 'individually_wrapped_food_options',
			'Hot water linen and laundry washing': 'hot_water_linen_and_laundry_washing',
			'Shared stationery removed': 'shared_stationery_removed',
			'Cashless payment service': 'cashless_payment_service',
			'Hotel room service app': 'hotel_room_service_app',
			'Anti-viral cleaning products': 'anti_viral_cleaning_products',
			'Rooms sanitized between stays': 'rooms_sanitized_between_stays',
			'Professional-grade sanitizing services': 'professional_grade_sanitizing_services',
			'Room sanitization opt-out available': 'room_sanitization_opt_out_available',
			'Breakfast in room': 'breakfast_in_room',
			'Guest rooms seal after sanitization': 'guest_rooms_seal_after_sanitization',
			'清潔與安全': 'cleanliness_and_safety',
			'清洁与安全': 'cleanliness_and_safety',
			'Cleanliness and Safety': 'cleanliness_and_safety',
			
			// Property Types
			'Hotel': 'hotel',
			'Resort': 'resort',
			'AirBNB': 'airbnb',
			'酒店': 'hotel',
			'度假村': 'resort',
			'民宿': 'airbnb',
			
			// Reception/Front Desk
			'Reception/Front Desk: 24-hour service, concierge, luggage storage-setting.': 'reception_front_desk_24_hour_service_concierge_luggage_storage_setting',
			'Reception/Front Desk: 24-hour service, concierge, luggage storage.': 'reception_front_desk_24_hour_service_concierge_luggage_storage'
		};
	
	// Check for specific mapping first
	if (specificFacilityMappings[facilityName]) {
		const mappedKey = specificFacilityMappings[facilityName];
		return props.translations[mappedKey] || facilityName;
	}
	
	// Convert facility name to translation key
	const key = facilityName.toLowerCase()
		.replace(/\s+/g, '_')
		.replace(/[()]/g, '')
		.replace(/,/g, '')
		.replace(/-/g, '_')
		.replace(/:/g, '__')  // Replace colons with double underscore
		.replace(/\./g, '')   // Remove dots
		.replace(/'/g, '')    // Remove apostrophes
		.replace(/\//g, '_')  // Replace slashes with underscore
		.replace(/_+/g, '_')  // Replace multiple underscores with single
		.replace(/^_|_$/g, ''); // Remove leading/trailing underscores
	
		// Try to get translation, fallback to original name
		return props.translations[key] || facilityName;
	};

	// Method to translate facility category names
	const translateFacilityCategory = (categoryName) => {
		if (!categoryName) return '';
		
		// Specific mappings for category names
		const specificMappings = {
			'Wellness and Recreation': 'wellness_and_recreation',
			'Business Facilities': 'business_facilities',
			'Family-Friendly Amenities': 'family_friendly_amenities',
			'Additional Services': 'additional_services',
			'Property Services': 'property_services',
			'Safety and Security': 'safety_and_security',
			'Services and Conveniences': 'services_and_conveniences',
			'Getting Around': 'getting_around',
			'Entertainment': 'entertainment',
			'Internet Access': 'internet_access',
			'物業類型': 'property_type',
			'物业类型': 'property_type',
			'Property Type': 'property_type',
			'兒童專區': 'kids_zone',
			'儿童专区': 'kids_zone',
			'Kids Zone': 'kids_zone',
			"Children's Area": 'kids_zone',
			'清潔與安全': 'cleanliness_and_safety',
			'清洁与安全': 'cleanliness_and_safety',
			'Cleanliness and Safety': 'cleanliness_and_safety',
			'服務與便利': 'services_and_conveniences',
			'服务与便利': 'services_and_conveniences',
			'交通便利': 'getting_around',
			'娛樂': 'entertainment',
			'娱乐': 'entertainment',
			'網路接入': 'internet_access',
			'网络接入': 'internet_access',
		};
	
		// Check for specific mapping first
		if (specificMappings[categoryName]) {
			const mappedKey = specificMappings[categoryName];
			return props.translations[mappedKey] || categoryName;
		}
		
		// Convert category name to translation key
		const key = categoryName.toLowerCase()
			.replace(/\s+/g, '_')
			.replace(/[()]/g, '')
			.replace(/,/g, '')
			.replace(/-/g, '_')
			.replace(/:/g, '__')  // Replace colons with double underscore
			.replace(/\./g, '')   // Remove dots
			.replace(/'/g, '')    // Remove apostrophes
			.replace(/\//g, '_')  // Replace slashes with underscore
			.replace(/_+/g, '_')  // Replace multiple underscores with single
			.replace(/^_|_$/g, ''); // Remove leading/trailing underscores
		
		// Try to get translation, fallback to original name
		return props.translations[key] || categoryName;
	};

	// Method to translate property type names
	const translatePropertyType = (propertyTypeName) => {
		if (!propertyTypeName) return '';
		
		// Specific mappings for property types
		const specificMappings = {
			'Hotel': 'hotel',
			'Resort': 'resort',
			'AirBNB': 'airbnb',
			'Airbnb': 'airbnb',
			'酒店': 'hotel',
			'度假村': 'resort',
			'民宿': 'airbnb'
		};
	
		// Check for specific mapping first
		if (specificMappings[propertyTypeName]) {
			const mappedKey = specificMappings[propertyTypeName];
			return props.translations[mappedKey] || propertyTypeName;
		}
		
		// Convert property type name to translation key
		const key = propertyTypeName.toLowerCase()
			.replace(/\s+/g, '_')
			.replace(/[()]/g, '')
			.replace(/,/g, '')
			.replace(/-/g, '_')
			.replace(/\./g, '')   // Remove dots
			.replace(/'/g, '')    // Remove apostrophes
			.replace(/\//g, '_')  // Replace slashes with underscore
			.replace(/_+/g, '_')  // Replace multiple underscores with single
			.replace(/^_|_$/g, ''); // Remove leading/trailing underscores
		
		// Try to get translation, fallback to original name
		return props.translations[key] || propertyTypeName;
	};
</script>

<style scoped>
	.popper-destination {
		position: absolute;
		background-color: white;
		width: 100%;
		padding: 16px;
		border-radius: 8px;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.06);
		z-index: 999;
		top: 55px;
	}

	.hotelTabs {
		margin-bottom: 1rem;
		margin-top: 18px;
	}
	.custom-image {
		width: 48px;
		height: 48px;
		border-radius: 8px;
	}

	.custom-input {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding: 0.5rem 1rem;
		border: 1px solid #ccc;
		border-radius: 4px;
		cursor: pointer;
		background-color: #fff;
		width: 300px;
	}

	.custom-input:hover {
		border-color: #6366f1;
	}

	.custom-input i {
		margin-left: 0.5rem;
		color: #6366f1;
	}

	.occupancy-button {
			width: 28px;
			height: 28px;
			border-radius: 100%;
	}

	.occupancy-text {
			font-size: 14px;
			font-weight: 600;
			margin: 0;
			width: 40px;
			text-align: center;
	}

	.spinner {
			animation: spin 1s linear infinite;
			font-size: 36px;
			width: 36px;
			height: 36px;
	}

	@keyframes spin {
			from {
				transform: rotate(0deg);
			}
			to {
				transform: rotate(360deg);
			}
	}
</style>