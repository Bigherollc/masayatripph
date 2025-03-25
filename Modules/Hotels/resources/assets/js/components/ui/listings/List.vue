<template>
	<!-- Hotel Listings -->
	<div class="row">
		<!-- Clear Filters Button -->
		<div class="col-12 mb-3" v-show="hasFilters">
			<div class="float-end">
				<Button @click="resetFilters" label="Clear Filter" icon="pi pi-filter-slash" variant="text" />
			</div>
		</div>

		<!-- No Results -->
		<div class="col-lg-12 p-2" v-if="hotels.total === 0">
			<div class="w-100 h-100 d-flex justify-content-center mt-5">
				<div class="d-flex flex-column text-center align-items-center">
					<i class="fas fa-times-circle fa-3x text-danger"></i>
					<div class="fs-5 lh-1 theme my-3">No available rooms found!</div>
				</div>
			</div>
		</div>

		<!-- Hotels List -->
		<ListItem 
      v-else 
      v-for="hotel in hotels.data"
      :key="hotel.id"
      :hotel="hotel"
    />
	</div>

	<Pagination />
</template>

<script setup>
	import { computed } from 'vue';
	import { useStore } from 'vuex';
	import Pagination from './Pagination.vue';
  import ListItem from './ListItem.vue';

	const store = useStore();

	// Computed state from Vuex
	const hotels = computed(() => store.state.hotels);
	const hasFilters = computed(() => store.state.hasFilters);
	const destination = computed(() => store.state.destination);
	const dates = computed(() => store.state.dates);
	const adults = computed(() => store.state.adults);
	const childrens = computed(() => store.state.childrens);
	const rooms = computed(() => store.state.rooms);
	const formattedDateRange = computed(() =>
		dates.value.length === 2 ? [formatDate(dates.value[0]), formatDate(dates.value[1])] : []
	);

	// Vuex Actions
	const searchHotels = (hasFilters = false, page = 1) => store.dispatch('fetchHotels', { page, hasFilters });
	const clearFilters = () => store.dispatch('resetFilters');
	const changePage = (page) => searchHotels(false, page);
	const resetFilters = () => {
		clearFilters();
		searchHotels();
	};

	// Helper function for hotel URLs
	const generateHotelUrl = (hotel) => {
		return `/hotels/${hotel.id}?destination=${encodeURIComponent(destination.value)}
						&startDate=${formattedDateRange.value.length > 1 ? formattedDateRange.value[0] : ''}
						&endDate=${formattedDateRange.value.length === 2 ? formattedDateRange.value[1] : ''}
						&adults=${adults.value}&children=${childrens.value}&rooms=${rooms.value}`;
	};

	// Date formatting function
	const formatDate = (date) => {
		if (!date) return null;
		const newDate = new Date(date);
		newDate.setHours(0, 0, 0, 0);
		return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as YYYY-MM-DD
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
