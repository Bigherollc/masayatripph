<template>
  <div class="w-100 bg-white border rounded" style="z-index: 1">
    <div class="w-100 p-3 border-b">
      <div class="custom-font-h1 text-start">Filter by:</div>
    </div>

    <!-- Property Type -->
    <div class="w-100 p-3 border-b">
      <Section title="Property Type" class="custom-font-h2 text-start">
        <div class="mt-2">
          <div class="d-flex flex-column gap-2">
            <div v-for="property in propertyTypes" :key="property.id" class="d-flex align-items-center gap-2">
              <Checkbox
                v-model="selectedPropertyTypes"
                :value="property.id"
                :disabled="loading"
                @change="applyFilters"
              />
              <small>{{ property.name }}</small>
              <span class="ms-auto">{{ property.count }}</span>
            </div>
          </div>
        </div>
      </Section>
    </div>

    <!-- Price Range -->
    <div class="w-100 p-3 border-b">
      <Section title="Your Budget (per night)" class="custom-font-h2 text-start">
        <div class="mt-2 pb-3">
          <div class="wrapper">
            <div class="values">
              <span>From </span>
              <span id="range1">{{ priceRange[0] }}</span>
              <span> to </span>
              <span id="range2">{{ priceRange[1] }}</span>
            </div>
            <div class="p-3">
              <Slider
                v-model="priceRange"
                range
                class="w-100"
                :max="20000"
                @slideend="applyFilters"
              />
            </div>
          </div>
        </div>
      </Section>
    </div>

    <!-- Star Rating -->
    <div class="w-100 p-3 border-b">
      <Section title="Star Rating" class="custom-font-h2 text-start">
        <div class="mt-2">
          <div v-for="i in 5" :key="i" class="d-flex gap-2 mb-1">
            <Checkbox v-model="selectedRatings" :value="i" :disabled="loading" @change="applyFilters" />
            <div>
              <span v-for="j in 5" :key="j" class="fa fa-star" :class="{ 'checked': i >= j }"></span>
            </div>
          </div>
        </div>
      </Section>
    </div>

    <!-- Hotel Amenities -->
    <div class="w-100 p-3 border-b" v-for="category in facilities" :key="category.id">
      <Section :title="category.category" class="custom-font-h2 text-start">
        <div class="mt-2 filter_section">
          <div class="d-flex flex-column gap-2">
            <div v-for="facility in category.facility" :key="facility.id">
              <!-- Facility -->
              <div class="d-flex align-items-start gap-2">
                <Checkbox 
                  v-model="selectedCategories" 
                  :value="facility.id" 
                  :disabled="loading" 
                  @change="toggleFacilityGroup(facility.id)"
                />
                <strong><small>{{ facility.facility }}</small></strong>
              </div>
            </div>
          </div>
        </div>
      </Section>
    </div>
  </div>
</template>

<script setup>
  import { computed } from 'vue';
  import { useStore } from 'vuex';
  import Section from '../ui/Section.vue';

  const store = useStore();

  // Computed state from Vuex
  const loading = computed(() => store.state.loading);
  const propertyTypes = computed(() => store.state.propertyTypes);
  // const selectedPropertyTypes = computed(() => store.state.selectedPropertyTypes);
  // const priceRange = computed(() => store.state.priceRange);
  const selectedRatings = computed(() => store.state.selectedRatings);
  const facilities = computed(() => store.state.facilities ?? []);

  const selectedPropertyTypes = computed({
    get: () => store.state.selectedPropertyTypes,
    set: (value) => store.dispatch('setSelectedPropertyTypes', value)
  });

  const priceRange = computed({
    get: () => store.state.priceRange,
    set: (value) => store.dispatch("setPriceRange", value),
  });

  // Vuex Actions
  const applyFilters = () => store.dispatch('fetchHotels', { hasFilters: true });
  const toggleFacilityGroup = (categoryId) => store.dispatch('toggleFacilityGroup', categoryId);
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
