<template>
  <div>
    <!-- Search Bar Component -->
    <SearchForm @onSearch="handleSeach" />

    <!-- Restaurant Grid -->
    <div class="row container mx-auto py-4" style="z-index: 1">
      <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pt-0 md:px-4 md:pt-3">
        <SearchFilter :targetDateCounts="targetDateCounts" :cuisineCounts="cuisineCounts" @onFilterChange="handleFilterChange" />
      </div>

      <div class="col-sm-12 col-lg-9 p-2">
        <div class="row">
          <Listings
            v-for="restaurant in filteredRestaurants"
            :key="restaurant.id"
            :restaurant="restaurant"
          />
        </div>
      </div>
    </div>
  </div>
</template>
  
<script setup>
  import { ref, computed, onMounted } from "vue";
  import axios from "axios";
  import SearchForm from "./ui/SearchForm.vue";
  import SearchFilter from "./ui/SearchFilter.vue";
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

  // Computed Property for Filtering Restaurants
  const filteredRestaurants = computed(() => {
    return restaurants.value.filter((restaurant) => {
      return (
        (!selectedFilters.value.selectedDates.length || selectedFilters.value.selectedDates.some(date => restaurant.availableTimes[date])) &&
        (!selectedFilters.value.selectedCuisines.length || restaurant.cuisines.some(c => selectedFilters.value.selectedCuisines.includes(c))) &&
        (!selectedFilters.value.selectedDiscount || restaurant.discountPercentage >= selectedFilters.value.selectedDiscount) &&
        (!selectedFilters.value.selectedCity || restaurant.city === selectedFilters.value.selectedCity.name) &&
        (!selectedFilters.value.selectedRestaurant || restaurant.name.toLowerCase().includes(selectedFilters.value.selectedRestaurant.toLowerCase()))
      );
    });
  });

  // Target Date Count with Label & Value
  const targetDateCounts = computed(() => {
    let counts = [];
    restaurants.value.forEach((restaurant) => {
      Object.keys(restaurant.availableTimes).forEach((key) => {
        if (restaurant.availableTimes[key]) {
          const index = counts.findIndex(count => count.value === key);
          counts = index === -1 
            ? [...counts, { label: key.replace('_', ' '), value: key, count: 1 }] 
            : counts.map((item, i) => 
                i === index ? { ...item, count: item.count + 1 } : item
              );
        }
      });
    });
    return counts;
  });

  const cuisineCounts = computed(() => {
    let counts = [];
    restaurants.value.forEach((restaurant) => {
      restaurant.cuisines.forEach((key) => {
        const index = counts.findIndex(count => count.value === key);
        counts = index === -1 
          ? [...counts, { label: key.replace('_', ' '), value: key, count: 1 }] 
          : counts.map((item, i) => 
              i === index ? { ...item, count: item.count + 1 } : item
            );
      });
    });
    return counts;
  });

  const handleSeach = (query) => {
    searchValue.value = query;
  };

  const handleFilterChange = (filters) => {
    selectedFilters.value = filters;
  }

  const fetch = async () => {
    try {
      const { data } = await axios.get('/api/v1/dining');

      restaurants.value = data;
    } catch (error) {
      console.log( error )
    }
  }

  onMounted(fetch);
</script>

<style scoped>
/* Custom styles if needed */
</style>
  