<template>
	<div class="w-100 bg-white border rounded" style="z-index: 1">
		<div class="w-100 p-3 border-b">
			<div class="custom-font-h1 text-start">{{ props.translations.filter_by || 'Filter by:' }}</div>
		</div>

		<!-- Property Type -->
		<div class="w-100 p-3 border-b">
			<Section :title="props.translations.property_type || 'Property Type'" class="custom-font-h2 text-start">
				<div class="mt-2">
					<div class="d-flex flex-column gap-3">
						<div v-for="property in propertyTypes" :key="property.id" class="d-flex align-items-center gap-2">
							<Checkbox
								v-model="selectedPropertyTypes"
								:value="property.id"
								:disabled="loading"
								@change="searchHotels(true)"
							/>
							<small>{{ property.name }}</small>
							<span class="ms-auto">{{ property.count }}</span>
						</div>
					</div>
				</div>
			</Section>
		</div>

		<!-- Price Range -->
		<div class="w-100 p-3 border-b">
			<Section :title="props.translations.your_budget_per_night || 'Your Budget (per night)'" class="custom-font-h2 text-start">
				<div class="mt-2 pb-3">
					<div class="wrapper">
						<div class="values">
							<span>{{ props.translations.from || 'From' }} </span>
							<span id="range1">{{ priceRange[0] }}</span>
							<span> {{ props.translations.to || 'to' }} </span>
							<span id="range2">{{ priceRange[1] }}</span>
						</div>
						<div class="p-3">
							<Slider
								v-model="priceRange"
								range
								class="w-100"
								:max="20000"
								@slideend="searchHotels(true)"
							/>
						</div>
					</div>
				</div>
			</Section>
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
		<div class="w-100 p-3 border-b" v-for="category in facilities" :key="category.id">
			<Section :title="translateFacilityCategory(category.category)" class="custom-font-h2 text-start" :has-show-all-button="true">
				<div class="d-flex flex-column gap-3">
					<div v-for="facility in category.facility" :key="facility.id">
						<!-- Facility -->
						<div class="d-flex align-items-start gap-2">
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
</template>

<script setup>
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
		selectedFacilities,
		searchHotels,
	} = useState();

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
			'Accessible Bathrooms: Grab bars and roll-in showers.': 'accessible_bathrooms__grab_bars_and_roll_in_showers'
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
		
		// Debug logging - remove this after testing
		console.log('Facility Name:', facilityName);
		console.log('Generated Key:', key);
		console.log('Translation Found:', props.translations[key]);
		console.log('Available translations keys:', Object.keys(props.translations).filter(k => k.includes('restaurant') || k.includes('bar') || k.includes('room_service') || k.includes('cafe')));
		console.log('---');
		
		// Try to get translation, fallback to original name
		return props.translations[key] || facilityName;
	};

	// Method to translate facility category names
	const translateFacilityCategory = (categoryName) => {
		if (!categoryName) return '';
		
		// First, check for specific mappings for database values that might be in different languages
		const specificMappings = {
			'健康與休閒': 'wellness_and_recreation',
			'健康与休闲': 'wellness_and_recreation',
			'Wellness and Recreation': 'wellness_and_recreation',
			'商務設施': 'business_facilities',
			'商务设施': 'business_facilities',
			'Business Facilities': 'business_facilities',
			'親子友善設施': 'family_friendly_amenities',
			'亲子友善设施': 'family_friendly_amenities',
			'Family-Friendly Amenities': 'family_friendly_amenities',
			'額外服務': 'additional_services',
			'额外服务': 'additional_services',
			'Additional Services': 'additional_services',
			'Dining and Beverage': 'dining_and_beverage',
			'Property Services': 'property_services',
			'Safety and Security': 'safety_and_security',
			'Services and Conveniences': 'services_and_conveniences',
			'Getting Around': 'getting_around',
			'Entertainment': 'entertainment',
			'Internet Access': 'internet_access',
			'For the Kids': 'for_the_kids',
			'Cleanliness and Safety': 'cleanliness_and_safety'
		};
		
		// Check for specific mapping first
		if (specificMappings[categoryName]) {
			const mappedKey = specificMappings[categoryName];
			// Debug logging for categories - remove this after testing
			console.log('Category Name:', categoryName);
			console.log('Mapped to Key:', mappedKey);
			console.log('Category Translation Found:', props.translations[mappedKey]);
			console.log('---');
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
		
		// Debug logging for categories - remove this after testing
		console.log('Category Name:', categoryName);
		console.log('Generated Category Key:', key);
		console.log('Category Translation Found:', props.translations[key]);
		console.log('---');
		
		// Try to get translation, fallback to original name
		return props.translations[key] || categoryName;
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