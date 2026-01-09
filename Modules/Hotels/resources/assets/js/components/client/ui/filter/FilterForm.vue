<template>
	<div class="w-100 bg-white border rounded" style="z-index: 1">
		<div class="w-100 p-3 border-b">
			<div class="custom-font-h1 text-start">
				{{ props.translations.filter_by || 'Filter by:' }}
				<span v-if="isTranslating" class="spinner ms-2 text-primary">
					<i class="fa fa-spinner fa-spin"></i>
				</span>
			</div>
		</div>

		<!-- Property Type -->
		<div class="w-100 p-3 border-b">
			<Section v-if="translatedPropertyTypes.some(p => p.count > 0)" :title="props.translations.property_type || 'Property Type'" class="custom-font-h2 text-start">
				<div class="mt-2">
					<div class="d-flex flex-column gap-3">
						<div v-for="property in translatedPropertyTypes" :key="property.id" >
							<div v-if="property.count > 0" class="d-flex align-items-center gap-2">
								<Checkbox
									v-model="selectedPropertyTypes"
									:value="property.id"
									:disabled="loading"
									@change="searchHotels(true)"
								/>
								<small>{{ property.translatedName || property.name }}</small>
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
						/>
						<input
							type="range"
							min="0"
							:max="sliderMaxValue"
							step="1"
							v-model="maxSliderValue"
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
							min="0"
							v-model="minSliderValue"
							style="text-align: right;"
							@input="handleMinInput"
							@blur="debouncedSearchHotels"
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
							@blur="debouncedSearchHotels"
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
		<div class="w-100 p-3 border-b" v-for="category in translatedFacilities" :key="category.id">
			<Section :title="category.translatedCategory || category.category" class="custom-font-h2 text-start" :has-show-all-button="true">
				<div class="d-flex flex-column gap-3">
					<div v-for="facility in category.translatedFacilityItems || category.facility" :key="facility.id">
						<!-- Facility -->
						<div class="d-flex align-items-start gap-2">
							<Checkbox 
								v-model="selectedFacilities" 
								:value="facility.id" 
								:disabled="loading" 
								@change="searchHotels(true)"
							/>
							<small>{{ facility.translatedFacility || facility.facility }}</small>
							<span class="ms-auto">{{ facility.count }}</span>
						</div>
					</div>
				</div>
			</Section>
		</div>
	</div>
</template>

<script setup>
	import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'
	import useState from '../../../../store/useState';
	import Section from './Section.vue';
	import { useGoogleTranslate } from '../../../../composables/useGoogleTranslate';

	// Define props to receive translations
	const props = defineProps({
		translations: {
			type: Object,
			default: () => ({})
		},
		currentLanguage: {
			type: String,
			default: 'en'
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
	let isInitializing = true; // Flag to track initialization phase
	
	// Debouncing variables
	let debounceTimer = null;
	const debounceDelay = 300; // 300ms delay
	
	// Function to debounce API calls
	const debouncedSearchHotels = () => {
		if (debounceTimer) {
			clearTimeout(debounceTimer);
		}
		
		debounceTimer = setTimeout(() => {
			searchHotels(true);
		}, debounceDelay);
	};
	
	// Cleanup debounce timer on component unmount
	onBeforeUnmount(() => {
		if (debounceTimer) {
			clearTimeout(debounceTimer);
		}
	});
	watch(priceRange, (newRange) => {
		if (!newRange || newRange.length !== 2) return;
		if(maxSliderValue.value == 0){
			maxSliderValue.value = newRange[1];
			sliderMaxValue.value = newRange[1];
			// Mark initialization as complete after setting initial values
			setTimeout(() => {
				isInitializing = false;
			}, 100);
		}
	}, { immediate: true });

	
	const minGap = 0

	// Prevent negative min input
	function handleMinInput() {
	if (minSliderValue.value < 0) minSliderValue.value = 0;
	}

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
		
		// Only trigger search if not in initial setup phase
		if (!isInitializing) {
			debouncedSearchHotels();
		}
	})

	watch(maxSliderValue, (newVal) => {
		if (newVal - minSliderValue.value <= minGap) {
			maxSliderValue.value = minSliderValue.value + minGap
		}
		priceRange.value = [minSliderValue.value, maxSliderValue.value];
		
		if(start){
			handleSliderRelease();
			start = false
		} else if (!isInitializing) {
			debouncedSearchHotels();
		}
	})

	// Optional: Auto-trigger search when max is released (use @mouseup)
	function handleSliderRelease() {
		// Clear any pending debounced search and search immediately
		if (debounceTimer) {
			clearTimeout(debounceTimer);
		}
		searchHotels(true);
	}

	// Initialize Google Translate composable
	const { 
		translateText, 
		translateBatch, 
		isTranslating, 
		setLanguage, 
		getCacheStats,
		clearCacheForLanguage,
		translationCount
	} = useGoogleTranslate();

	// Reactive stores for translated values
	const translatedPropertyTypes = ref([]);
	const translatedFacilities = ref([]);

	// Set current language
	setLanguage(props.currentLanguage);

	// Watch for language changes and re-translate
	watch(() => props.currentLanguage, (newLanguage) => {
		setLanguage(newLanguage);
		translateAllContent();
	});

	// Watch for data changes and translate
	watch([propertyTypes, facilities], () => {
		translateAllContent();
	}, { deep: true });

	// Function to translate all content using batch translation
	const translateAllContent = async () => {
		if (props.currentLanguage === 'en') {
			// If English, just copy original data
			translatedPropertyTypes.value = propertyTypes.value || [];
			translatedFacilities.value = facilities.value || [];
			return;
		}

		try {
			// Set translation language
			setLanguage(props.currentLanguage);

			// Collect all texts that need translation
			const textsToTranslate = [];
			
			// Property type names
			if (propertyTypes.value) {
				propertyTypes.value.forEach(property => {
					if (property.name && !textsToTranslate.includes(property.name)) {
						textsToTranslate.push(property.name);
					}
				});
			}
			
			// Facility category names and facility names
			if (facilities.value) {
				facilities.value.forEach(category => {
					if (category.category && !textsToTranslate.includes(category.category)) {
						textsToTranslate.push(category.category);
					}
					if (category.facility) {
						category.facility.forEach(facility => {
							if (facility.facility && !textsToTranslate.includes(facility.facility)) {
								textsToTranslate.push(facility.facility);
							}
						});
					}
				});
			}

			// Remove duplicates and empty strings
			const uniqueTexts = [...new Set(textsToTranslate)].filter(text => text && text.trim());

			// Use batch translation for efficiency (now with chunking support)
			if (uniqueTexts.length > 0) {
				const translationResults = await translateBatch(uniqueTexts, props.currentLanguage, 'en');

				// Apply translations to property types
				if (propertyTypes.value) {
					const translatedPropTypes = propertyTypes.value.map(property => ({
						...property,
						translatedName: translationResults[property.name] || property.name
					}));
					translatedPropertyTypes.value = translatedPropTypes;
				}

				// Apply translations to facilities
				if (facilities.value) {
					const translatedFacs = facilities.value.map(category => {
						const translatedFacilityItems = category.facility ? category.facility.map(facility => ({
							...facility,
							translatedFacility: translationResults[facility.facility] || facility.facility
						})) : [];

						return {
							...category,
							translatedCategory: translationResults[category.category] || category.category,
							translatedFacilityItems
						};
					});
					translatedFacilities.value = translatedFacs;
				}
			} else {
				translatedPropertyTypes.value = propertyTypes.value || [];
				translatedFacilities.value = facilities.value || [];
			}
		} catch (error) {
			// Fallback to original data on error
			translatedPropertyTypes.value = propertyTypes.value || [];
			translatedFacilities.value = facilities.value || [];
		}
	};

	// Initialize translations on mount
	onMounted(() => {
		translateAllContent();
	});

	// Watch for language changes and re-translate
	watch(() => props.currentLanguage, (newLanguage, oldLanguage) => {
		if (newLanguage !== oldLanguage) {
			translateAllContent();
		}
	});

	// Watch for data changes and re-translate if needed
	watch([propertyTypes, facilities], () => {
		translateAllContent();
	}, { deep: true });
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

/* Firefox-only slider styles */
@-moz-document url-prefix() {
  .container {
	position: relative;
	width: 100%;
	box-sizing: border-box;
	margin: 0;
	padding: 0;
	margin-top: 30px;
  }
  input[type="range"] {
	appearance: none;
	width: 100%;
	height: 6px;
	background: transparent;
	outline: none;
	margin: 0;
	padding: 0;
	box-sizing: border-box;
	margin-top: -4px;
  }
  input[type="range"]::-moz-range-thumb {
	width: 18px;
	height: 18px;
	border-radius: 50%;
	background: #3264fe;
	border: 2px solid #fff;
	box-shadow: 0 2px 6px rgba(50,100,254,0.2);
	cursor: pointer;
	transition: background 0.3s;
	margin-top: -6px; 
	margin-left: -2px; 
	margin-right: -2px;
  }
  input[type="range"]::-moz-range-thumb:hover {
	background: #274fc1;
  }
  input[type="range"]::-moz-range-track {
	height: 6px;
	border-radius: 3px;
	background: transparent;
  }
  input[type="range"]::-moz-focus-outer {
	border: 0;
  }
  input[type="range"]:focus {
	outline: none;
  }
}
</style>