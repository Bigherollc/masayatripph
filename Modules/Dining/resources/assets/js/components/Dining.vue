<template>
    <div class="container mx-auto px-4">
      <!-- Search Bar -->
      <div class="bg-gray-100 p-4 rounded-lg flex flex-col md:flex-row items-center justify-between">
        <!-- Location Input -->
        <input
          type="text"
          v-model="searchQuery"
          placeholder="Enter Location..."
          class="w-full md:w-1/4 p-3 border rounded-md mr-2"
        />
  
        <!-- Date Selection -->
        <select v-model="selectedDate" class="w-full md:w-1/4 p-3 border rounded-md mr-2">
          <option value="">Select Time</option>
          <option value="MORNING">Morning</option>
          <option value="AM_SNACKS">AM Snacks</option>
          <option value="LUNCH">Lunch</option>
          <option value="PM_SNACKS">PM Snacks</option>
          <option value="DINNER">Dinner</option>
        </select>
  
        <!-- Cuisine Selection -->
        <select v-model="selectedCuisine" class="w-full md:w-1/4 p-3 border rounded-md mr-2">
          <option value="">Select Cuisine</option>
          <option value="Buffet">Buffet</option>
          <option value="Asian">Asian</option>
          <option value="Italian">Italian</option>
          <option value="Western">Western</option>
        </select>
  
        <!-- Discount Selection -->
        <select v-model="selectedDiscount" class="w-full md:w-1/4 p-3 border rounded-md mr-2">
          <option value="">Select Discount</option>
          <option value="10">10%+</option>
          <option value="20">20%+</option>
          <option value="50">50%+</option>
        </select>
  
        <!-- Search Button -->
        <button 
          @click="filterRestaurants" 
          class="bg-pink-500 text-white px-6 py-3 rounded-md flex items-center">
          🔍 Search
        </button>
      </div>
  
      <!-- Restaurant Grid -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
        <div v-for="restaurant in filteredRestaurants" :key="restaurant.id" class="bg-white shadow-md rounded-lg overflow-hidden">
          <img :src="restaurant.image" alt="Restaurant Image" class="w-full h-48 object-cover">
          <div class="p-4">
            <p class="text-sm text-pink-600">{{ restaurant.location }}</p>
            <h3 class="text-lg font-semibold mt-1">{{ restaurant.name }}</h3>
            <p class="text-sm text-gray-500">Cuisine: {{ restaurant.cuisine }}</p>
            <p class="text-sm text-gray-500">Discount: {{ restaurant.discount }}%</p>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    data() {
      return {
        searchQuery: "",
        selectedDate: "",
        selectedCuisine: "",
        selectedDiscount: "",
        restaurants: [
          { id: 1, name: "Lorem Ipsum Diner", location: "Manila", cuisine: "Buffet", discount: 50, image: "https://via.placeholder.com/300" },
          { id: 2, name: "Dolor Sit Eatery", location: "Cebu", cuisine: "Asian", discount: 20, image: "https://via.placeholder.com/300" },
          { id: 3, name: "Consectetur Grill", location: "Davao", cuisine: "Italian", discount: 10, image: "https://via.placeholder.com/300" },
          { id: 4, name: "Adipiscing BBQ", location: "Quezon City", cuisine: "Western", discount: 30, image: "https://via.placeholder.com/300" },
        ],
      };
    },
    computed: {
      filteredRestaurants() {
        return this.restaurants.filter((restaurant) => {
          return (
            (!this.searchQuery || restaurant.location.toLowerCase().includes(this.searchQuery.toLowerCase())) &&
            (!this.selectedDate || restaurant.date === this.selectedDate) &&
            (!this.selectedCuisine || restaurant.cuisine === this.selectedCuisine) &&
            (!this.selectedDiscount || restaurant.discount >= parseInt(this.selectedDiscount))
          );
        });
      },
    },
    methods: {
      filterRestaurants() {
        // Simply triggers computed property reactivity
      }
    }
  };
  </script>
  
  <style scoped>
  /* Custom styles if needed */
  </style>
  