<template>
  <div>
    <!-- Search Bar Component -->
    <SearchForm @onSearch="handleSeach" />

    <!-- Restaurant Grid -->
    <div class="row container mx-auto px-2 py-4 gap-3" style="z-index: 1">
      <Listings
        v-for="restaurant in restaurants"
        :key="restaurant.id"
        :restaurant="restaurant"
      />
    </div>
  </div>
</template>
  
<script setup>
  import { ref, computed, watchEffect } from "vue";
  import axios from "axios";
  import SearchForm from "./ui/SearchForm.vue";
  import Listings from "./ui/Listings.vue";

  const selectedFilters = ref({
    selectedDates: [],
    selectedCuisines: [],
    selectedDiscount: 0,
    selectedCity: null,
    selectedRestaurant: "",
  });
  const searchValue = ref("");
  const restaurants = ref([]);

  // Target Date Count with Label & Value
  const dateCounts = computed(() => {
    const counts = {};
    // restaurants.value.forEach((restaurant) => {
    //   Object.keys(restaurant.availableTimes).forEach((key) => {
    //     if (restaurant.availableTimes[key]) {
    //       if ( counts[key] ) {
    //         counts[key] += 1;
    //       } else {
    //         counts[key] = 1;
    //       }          
    //     }
    //   });
    // });
    return counts;
  });

  const cuisineCounts = computed(() => {
    const counts = {};
    // restaurants.value.forEach((restaurant) => {
    //   restaurant.cuisines.forEach((key) => {
    //     if ( counts[key] ) {
    //       counts[key] += 1;
    //     } else {
    //       counts[key] = 1;
    //     }    
    //   });
    // });
    return counts;
  });

  const handleSeach = (query) => {
    searchValue.value = query;
  };

  const handleFilterChange = (filters) => {
    selectedFilters.value = filters;
  }

  // Convert filters into query parameters
  const queryParams = computed(() => {
    let query = {};

    if (selectedFilters.value.selectedCity) {
      query.selectedCity = selectedFilters.value.selectedCity.name;
    }

    if (selectedFilters.value.selectedRestaurant) {
      query.selectedRestaurant = selectedFilters.value.selectedRestaurant;
    }

    return query;
  });

  // Fetch restaurants based on query parameters
  watchEffect(async (onInvalidate) => {
    const controller = new AbortController();
    const signal = controller.signal;

    // Cancel the previous request if a new one is triggered
    onInvalidate(() => controller.abort());

    try {
      const { data } = await axios.get("/api/v1/dining/restaurants", {
        params: queryParams.value,
        signal,
      });
      restaurants.value = data;
    } catch (error) {
      if (axios.isCancel(error)) {
        console.log("Request canceled:", error.message);
      } else {
        console.error("API error:", error);
      }
    }
  });
</script>

<style scoped>
/* Custom styles if needed */
</style>
  