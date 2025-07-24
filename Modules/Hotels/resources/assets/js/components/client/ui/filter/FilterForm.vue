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
		
		// Convert facility name to translation key
		const key = generateTranslationKey(facilityName);
		
		// Get translation from props
		const translation = props.translations[key];
		
		// Check if translation exists and is not just the key returned by Laravel
		if (translation && !translation.startsWith('messages.')) {
			return translation;
		}
		
		// Fallback to original facility name
		return facilityName;
	};

	// Method to translate facility category names
	const translateFacilityCategory = (categoryName) => {
		if (!categoryName) return '';
		
		// Convert category name to translation key
		const key = generateTranslationKey(categoryName);
		
		// Get translation from props
		const translation = props.translations[key];
		
		// Check if translation exists and is not just the key returned by Laravel
		if (translation && !translation.startsWith('messages.')) {
			return translation;
		}
		
		// Fallback to original category name
		return categoryName;
	};

	// Method to translate property type names
	const translatePropertyType = (propertyTypeName) => {
		if (!propertyTypeName) return '';
		
		// Convert property type name to translation key
		const key = generateTranslationKey(propertyTypeName);
		
		// Get translation from props
		const translation = props.translations[key];
		
		// Check if translation exists and is not just the key returned by Laravel
		if (translation && !translation.startsWith('messages.')) {
			return translation;
		}
		
		// Fallback to original property type name
		return propertyTypeName;
	};

	// Centralized method to generate translation keys
	const generateTranslationKey = (text) => {
		return text.toLowerCase()
			.replace(/\s+/g, '_')                    // Replace spaces with underscores
			.replace(/[()]/g, '')                    // Remove parentheses
			.replace(/,/g, '')                       // Remove commas
			.replace(/-/g, '_')                      // Replace hyphens with underscores
			.replace(/:/g, '__')                     // Replace colons with double underscore
			.replace(/\./g, '')                      // Remove dots
			.replace(/'/g, '')                       // Remove apostrophes
			.replace(/\//g, '_')                     // Replace slashes with underscore
			.replace(/\[|\]/g, '')                   // Remove square brackets
			.replace(/!/g, '')                       // Remove exclamation marks
			.replace(/&/g, '_and_')                  // Replace & with _and_
			.replace(/\+/g, '_plus_')                // Replace + with _plus_
			.replace(/%/g, '_percent_')              // Replace % with _percent_
			.replace(/@/g, '_at_')                   // Replace @ with _at_
			.replace(/#/g, '_hash_')                 // Replace # with _hash_
			.replace(/\$/g, '_dollar_')              // Replace $ with _dollar_
			.replace(/\*/g, '_star_')                // Replace * with _star_
			.replace(/\^/g, '_caret_')               // Replace ^ with _caret_
			.replace(/~/g, '_tilde_')                // Replace ~ with _tilde_
			.replace(/`/g, '_backtick_')             // Replace ` with _backtick_
			.replace(/\|/g, '_pipe_')                // Replace | with _pipe_
			.replace(/\\/g, '_backslash_')           // Replace \ with _backslash_
			.replace(/"/g, '')                       // Remove double quotes
			.replace(/</g, '_less_than_')            // Replace < with _less_than_
			.replace(/>/g, '_greater_than_')         // Replace > with _greater_than_
			.replace(/\?/g, '_question_')            // Replace ? with _question_
			.replace(/=/g, '_equals_')               // Replace = with _equals_
			.replace(/\+/g, '_plus_')                // Replace + with _plus_
			.replace(/;/g, '_semicolon_')            // Replace ; with _semicolon_
			.replace(/_+/g, '_')                     // Replace multiple underscores with single
			.replace(/^_|_$/g, '')                   // Remove leading/trailing underscores
			.trim();                                 // Trim any remaining whitespace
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