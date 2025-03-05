<template>
  <div class="row container mx-auto py-1">
    <div class="col-12 bg-white border rounded" style="z-index: 1;">
      <div class="w-100 py-2 border-b">
        <div class="custom-font-h1 text-start">Filter by:</div>
      </div>

      <!-- Target Date Selection -->
      <div class="py-2">
        <label class="fw-bold">Target Date</label>
        <div v-for="time in dateOptions" :key="time.value" class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <Checkbox v-model="selectedDates" :inputId="time.value" :value="time.value" class="me-2" />
            <label :for="time.value">{{ time.label }}</label>
          </div>
          <span class="text-muted">{{ time.count }}</span>
        </div>
      </div>

      <Divider />

      <!-- Cuisine Type -->
      <div class="py-2">
        <label class="fw-bold">Cuisine Type</label>
        <div v-for="cuisine in cuisineOptions" :key="cuisine.value" class="d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <Checkbox v-model="selectedCuisines" :inputId="cuisine.value" :value="cuisine.value" class="me-2" />
            <label :for="cuisine.value">{{ cuisine.label }}</label>
          </div>
          <span class="text-muted">{{ cuisine.count }}</span>
        </div>
      </div>

      <Divider />

      <!-- Discount Slider -->
      <div class="py-2">
        <label class="fw-bold">Discount Percentage</label>
        <Slider v-model="selectedDiscount" :min="0" :max="100" class="w-100" />
        <p class="mt-2">Minimum Discount: <strong>{{ selectedDiscount }}%</strong></p>
      </div>

      <Divider />

      <!-- Select City -->
      <div class="py-2">
        <label class="fw-bold">Search City</label>
        <AutoComplete v-model="selectedCity" :suggestions="filteredCities" optionLabel="name" @complete="filterCity" placeholder="Search for a city..." class="w-100" />
      </div>

      <Divider />

      <!-- Select Restaurant -->
      <div class="py-2">
        <label class="fw-bold">Search Restaurant</label>
        <InputText v-model="selectedRestaurant" placeholder="Enter restaurant name..." class="w-100" />
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, defineProps, defineEmits, onMounted, watch, watchEffect } from "vue";
  import InputText from "primevue/inputtext";
  import Divider from "primevue/divider";
  import Slider from "primevue/slider";
  import Checkbox from "primevue/checkbox";
  import AutoComplete from "primevue/autocomplete";

  // Props received from parent component
  const { dateCounts, cuisineCounts } = defineProps({
    dateCounts: Object,
    cuisineCounts: Object,
  });

  // Declare the `emit` function
  const emit = defineEmits(["onFilterChange"]);

  // Selected filter values
  const selectedDates = ref([]);
  const selectedCuisines = ref([]);
  const selectedDiscount = ref(0);
  const selectedCity = ref(null);
  const selectedRestaurant = ref("");

  // Philippine cities (for auto-complete search)
  const filteredCities = ref([]);
  const philippineCities = ref([]);

  // Available cuisine types
  const cuisineOptions = ref([
    { label: "Buffet", value: "Buffet", count: 0 },
    { label: "Asian", value: "Asian", count: 0 },
    { label: "Italian", value: "Italian", count: 0 },
    { label: "Western", value: "Western", count: 0 },
  ]);

  // Target meal times
  const dateOptions = ref([
    { label: "Morning", value: "Morning", count: 0 },
    { label: "AM Snacks", value: "AM_Snacks", count: 0 },
    { label: "Lunch", value: "Lunch", count: 0 },
    { label: "PM Snacks", value: "PM_Snacks", count: 0 },
    { label: "Dinner", value: "Dinner", count: 0 },
  ]);

  // Watch for changes in cuisineCounts, dateOptions and update the count in cuisineOptions, dateOptions
  watchEffect(() => {
    cuisineOptions.value.forEach((option) => {
      option.count = cuisineCounts[option.value] ?? 0;
    });
    dateOptions.value.forEach((option) => {
      option.count = dateCounts[option.value] ?? 0;
    });
  });

  // Fetch Philippine cities (mock API)
  const fetchCities = async () => {
    try {
      const response = await fetch("https://psgc.cloud/api/cities");
      const data = await response.json();
      philippineCities.value = data.map((city) => ({
        name: city.name.replace(/^City of\s+/i, "").trim(),
      }));
    } catch (error) {
      console.error("Error fetching cities:", error);
    }
  };

  // Filter city suggestions
  const filterCity = (event) => {
    setTimeout(() => {
      filteredCities.value = event.query
        ? philippineCities.value.filter((city) =>
            city.name.toLowerCase().startsWith(event.query.toLowerCase())
          )
        : [...philippineCities.value];
    }, 250);
  };

  // Emit filter changes whenever a selection is made
  const onFilterChange = () => {
    emit("onFilterChange", {
      selectedDates: selectedDates.value,
      selectedCuisines: selectedCuisines.value,
      selectedDiscount: selectedDiscount.value,
      selectedCity: selectedCity.value,
      selectedRestaurant: selectedRestaurant.value,
    });
  };

  // Watch for changes and trigger `onFilterChange`
  watch([selectedDates, selectedCuisines, selectedDiscount, selectedCity, selectedRestaurant], onFilterChange, { deep: true });

  // Fetch cities when the component mounts
  onMounted(fetchCities);
</script>

<style scoped>
  .filter-sidebar {
    width: 250px;
    background: white;
  }
</style>
