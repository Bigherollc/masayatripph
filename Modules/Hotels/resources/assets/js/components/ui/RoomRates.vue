<template>
	<div class="mt-4 d-flex justify-content-between">
		<!-- Left Section: Min Price -->
		<div class="d-flex flex-column align-items-start">
			<small>{{ minPriceText ?? 'For as low as' }}</small>
			<div class="fs-4 lh-1 fw-bold theme">{{ minPrice }}</div>
		</div>

		<!-- Right Section: Masaya Points -->
		<div class="d-flex flex-column align-items-end">
			<small>{{ minMasayaPointsText ?? 'For as low as' }}</small>
			<div class="d-block tooltip-main">
				<div class="fs-4 lh-1 fw-bold theme">{{ formatPoints(minMasayaPoints) }}pts</div>

				<!-- Tooltip Content -->
				<div class="custom-tooltip-content right">
					<p v-if="isAuthenticated">
						You can book this hotel for as low as {{ formatPoints(room[0]?.masayaPoints) }} Masaya Points! If you don't have enough points, visit the
						<a href="/masayaPoints" class="fw-bold theme">Masaya store</a>
						or check your
						<a href="/profile#containerMasayaPoints" class="fw-bold theme">profile</a>
						to view your current balance.
					</p>
					<p v-else>
						You can book this hotel for as low as {{ formatPoints(room[0]?.masayaPoints) }} Masaya Points!
						<a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="fw-bold theme">
							Log in to purchase Masaya points!
						</a>
					</p>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup>
	import { computed, defineProps } from 'vue';
	import { useStore } from 'vuex';

	defineProps({
		isAuthenticated: {
			type: Boolean,
			required: true
		},
		masayaPoints: {
			type: Number,
			required: true
		},
		minPrice: {
			type: Number,
			required: true
		},
		minPriceText: {
			type: String,
		},
		minMasayaPoints: {
			type: Number,
			required: true
		},
		minMasayaPointsText: {
			type: String,
		},		
	});
	
	const store = useStore();
	
	// Reactive State from Vuex
	const minPrice = computed(() => store.state.minPrice);
	const minMasayaPoints = computed(() => store.state.minMasayaPoints);
	const room = computed(() => store.state.room);
	const isAuthenticated = computed(() => store.state.isAuthenticated);
	
	// Methods
	const translate = (text) => {
			return store.state.translations[text] || text; // Mock translation function
	};
	
	const convert = (value) => {
			return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'PHP' }).format(value);
	};
	
	const formatPoints = (points) => {
			return points ? new Intl.NumberFormat().format(points) : 0;
	};
</script>

<style scoped>
/* Add any specific styling if needed */
</style>
