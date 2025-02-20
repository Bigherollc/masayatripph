<template>
  <div>
    <!-- Search Bar Component -->
    <SearchForm @onSearch="handleSeach" />

    <!-- Restaurant Grid -->
    <div class="row container mx-auto py-4" style="z-index: 1">
      <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pt-0 md:px-4 md:pt-3">
        <SearchFilter />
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
  import { ref, computed } from "vue";
  import SearchForm from "./ui/SearchForm";
  import SearchFilter from "./ui/SearchFilter";
  import Listings from "./ui/Listings.vue";

  const searchValue = ref("");
  const restaurants = ref([
    {
      id: 1,
      name: "Food Capital @ Grand Copthorne",
      location: "Singapore",
      rating: 4.3,
      reservations: "11.5k",
      priceCategory: 3,
      isHot: true,
      image: "https://via.placeholder.com/300",
      cuisine: "Buffet",
      discounts: [
        { time: "18:00", percentage: "-30" },
        { time: "18:30", percentage: "-30" },
        { time: "19:00", percentage: "-40" },
        { time: "19:30", percentage: "-40" },
        { time: "20:00", percentage: "-40" },
      ],
    },
    {
      id: 2,
      name: "Dolor Sit Eatery",
      location: "Cebu",
      rating: 4.1,
      reservations: "8.2k",
      priceCategory: 2,
      isHot: false,
      image: "https://via.placeholder.com/300",
      cuisine: "Asian",
      discounts: [
        { time: "18:00", percentage: "-20" },
        { time: "19:00", percentage: "-30" },
        { time: "20:00", percentage: "-30" },
      ],
    },
    {
      id: 3,
      name: "Consectetur Grill",
      location: "Davao",
      rating: 4.5,
      reservations: "5.9k",
      priceCategory: 4,
      isHot: true,
      image: "https://via.placeholder.com/300",
      cuisine: "Italian",
      discounts: [
        { time: "17:00", percentage: "-10" },
        { time: "19:00", percentage: "-20" },
        { time: "21:00", percentage: "-30" },
      ],
    },
  ]);

  // Computed Property for Filtering Restaurants
  const filteredRestaurants = computed(() => {
    return restaurants.value.filter((restaurant) => {
      return true;
    });
  });

  const handleSeach = (query) => {
    searchValue.value = query;
  };
</script>

<style scoped>
/* Custom styles if needed */
</style>
  