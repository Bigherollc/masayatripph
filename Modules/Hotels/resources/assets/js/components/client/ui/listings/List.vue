<template>
  <div class="row">
    <div class="col-12 mb-3" v-show="hasFilters">
      <div class="float-end">
        <Button @click="resetFilters" :label="props.translations.clear_filter || 'Clear Filter'"
          icon="pi pi-filter-slash" variant="text" />
      </div>
    </div>

    <template v-if="hotels.total > 0">
      <ListItem v-for="hotel in hotels.data" :key="hotel.id" :hotel="hotel" :translations="props.translations" />
    </template>

    <template v-else>
      <div class="col-12">
        <div class="alert  text-center" role="alert">
          <i class="pi pi-info-circle me-2"></i>
          {{ props.translations.no_hotels_found_criteria || 'No hotels found matching your criteria.' }}
          <span v-if="featuredHotels && featuredHotels.length > 0">{{ props.translations.featured_hotels_intro || 'Here
            are some featured hotels you might like:' }}</span>
        </div>
      </div>

      <div class="col-12 mt-5" v-if="featuredHotels && featuredHotels.length > 0">
        <h3 class="text-center mb-4">{{ props.translations.featured_hotels || 'Featured Hotels' }}</h3>
        <div class="row">
          <ListItem v-for="hotel in featuredHotels" :key="'featured-' + hotel.id" :hotel="hotel"
            :translations="props.translations" />
        </div>
      </div>
    </template>
  </div>

  <Pagination :translations="props.translations" />
</template>
<script setup>
import Pagination from './Pagination.vue';
import ListItem from './ListItem.vue';
import useState from '../../../../store/useState';
import { onMounted, defineProps } from 'vue';

const props = defineProps({
  translations: {
    type: Object,
    default: () => ({}),
  },
});

const {
  hotels,
  hasFilters,
  resetFilters,
  featuredHotels,
  getFeaturedHotels,
} = useState();
console.log("featuredHotels", featuredHotels);

onMounted(() => {
  getFeaturedHotels();
});
</script>
