<template>
	<div class="w-100 position-relative" tabindex="-1" ref="typeAheadWrapperRef">
		<InputText
			v-model="destination"
			:placeholder="props.translations.where_to || 'Where to?'"
			size="large"
			@focus="toggleTypeAhead"
			@keydown.enter="searchHotels(hasFilters)"
		/>

		<div v-if="showTypeAhead" class="popper-destination">
			<div class="row">
				<div class="col-md-12 d-flex flex-column gap-2">
					<label>{{ props.translations.destinations_philippines || 'Destinations in the Philippines' }}</label>
					<div v-if="loading" class="d-flex justify-content-center">
						<i class="fa-solid fa-spinner spinner"></i>
					</div>
					<div class="d-flex gap-2 flex-wrap" v-else>
						<div
							class="d-flex gap-2 align-items-center"
							v-for="hotel in featuredHotels"
							:key="hotel.id"
							:style="getItemStyles(mouseOveredDestination.id === hotel.id)"
							@mouseover="handleDestinationMouseover(hotel)"
							@mouseleave="handleDestinationMouseleave"
							@click="handleDestinationClick(hotel)"
						>
							<img :src="hotel.image" alt="" class="custom-image" />
							<div class="d-flex flex-column gap-1 text-left">
								<p class="m-0 fw-semibold fs-6">{{ getLocalizedHotelName(hotel.name) }}</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup>
  import { ref, onMounted, onBeforeUnmount } from 'vue';
	import useState from '../../../../store/useState';

	// Define props to receive translations
	const props = defineProps({
		translations: {
			type: Object,
			default: () => ({})
		}
	});

  const typeAheadWrapperRef = ref(null);
	const showTypeAhead = ref(false);
	const mouseOveredDestination = ref({});

	const {
    loading,
    featuredHotels,
		destination,
		hasFilters,
		searchHotels,
		getFeaturedHotels,
  } = useState();
  
	// Custom Functions
	const handleDestinationMouseleave = () => mouseOveredDestination.value = {};

  const handleDestinationMouseover = (destination) => mouseOveredDestination.value = destination;

  const handleDestinationClick = (hotel) => {
		showTypeAhead.value = false;
		destination.value = hotel.name;
	}

	const handleClickOutsideTypeAhead = (event) => {
		if (
			showTypeAhead.value &&
			typeAheadWrapperRef.value &&
			!typeAheadWrapperRef.value.contains(event.target)
		) {
			showTypeAhead.value = false;
		}
	};

	const toggleTypeAhead = () => showTypeAhead.value = !showTypeAhead.value;

  const getItemStyles = (isHover) => `
    background-color: ${isHover ? "#F614CD" : "white"};
    flex: 0 0 calc(50% - 4px); /* Each item takes up 50% of the row */
    box-sizing: border-box;
    padding: 10px;
    text-align: center;
    color: ${isHover ? "white" : "#777777"};
    border-radius: 8px;
    cursor: pointer;
    transition: 300ms;
  `
	
	// Helper function for localized hotel names
	const getLocalizedHotelName = (hotelName) => {
		if (!hotelName || !props.translations) return hotelName;
		
		const hotelKey = hotelName.toLowerCase()
			.replace(/\s+/g, '_')
			.replace(/[^\w_]/g, '');
		return props.translations[hotelKey] || hotelName;
	};

	onMounted(() => {
		getFeaturedHotels();
		document.addEventListener('click', handleClickOutsideTypeAhead);
	});

	onBeforeUnmount(() => {
		document.removeEventListener('click', handleClickOutsideTypeAhead);
	});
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
  .custom-image {
    width: 48px;
    height: 48px;
    border-radius: 8px;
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
