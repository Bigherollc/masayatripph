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
					<div class="fs-5 lh-1 theme my-3">{{ props.translations.no_available_rooms_found || 'No available rooms found!' }}</div>
				</div>
			</div>
		</div>

		<!-- Hotels List -->
		<ListItem
          v-else
          v-for="hotel in hotels.data"
          :key="hotel.id"
          :hotel="hotel"
          :translations="props.translations"
        />

	</div>

	<Pagination />
</template>

<script setup>
	import Pagination from './Pagination.vue';
  import ListItem from './ListItem.vue';
  import useState from '../../../../store/useState';
  import { onMounted, ref, defineProps } from "vue";

  const props = defineProps({
    translations: {
      type: Object,
      default: () => ({})
    }
  });

	const {
    hotels,
    hasFilters,
    resetFilters
  } = useState();



</script>
