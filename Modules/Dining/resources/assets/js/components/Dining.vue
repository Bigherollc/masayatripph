<template>
  <div>
    <!-- Search Bar Component -->
    <SearchForm @onSearch="handleSeach" :translations="props.translations" />

    <!-- Restaurant Grid -->
    <div class="row container mx-auto px-0 py-4" style="z-index: 1">
      <!-- Popular Heading -->
      <h5 v-if="!loading && restaurants.total > 0">{{ props.translations?.popular || 'Popular' }}</h5>
      
      <div class="col-sm-12" v-if="loading">
        <div class="w-100 h-100 d-flex justify-content-center mt-5">
          <div class="d-flex flex-column text-center align-items-center">
            <div
              class="spinner-border theme"
              role="status"
              style="width: 3rem; height: 3rem"
            >
              <span class="visually-hidden">{{ props.translations?.loading || 'Loading...' }}</span>
            </div>
            <div class="fs-5 lh-1 theme my-3">
              {{ props.translations?.searching_restaurants_please_wait || 'Searching restaurants, please wait ....' }}
            </div>
          </div>
        </div>
      </div>


      <!-- No Results -->
      <div class="col-lg-12 p-2" v-if="!loading && restaurants.total === 0">
        <div class="w-100 h-100 d-flex justify-content-center mt-5">
          <div class="d-flex flex-column text-center align-items-center">
            <i class="fas fa-times-circle fa-3x text-danger"></i>
            <div class="fs-5 lh-1 theme my-3">{{ props.translations?.no_restaurant_match || 'No restaurant match.' }}</div>
          </div>
        </div>
      </div>

      <Listings
        v-for="restaurant in restaurants.data"
        :key="restaurant.id"
        :restaurant="restaurant"
        :translations="props.translations"
        v-if="!loading"
      />
    </div>
    <div
      class="d-flex align-items-center justify-content-center mt-2"
      v-if="restaurants.total > 12"
    >
      <nav aria-label="Page navigation">
        <ul class="pagination pagination-lg">
          <li
            class="page-item"
            :class="{'disabled': !restaurants.prev_page_url}"
          >
            <button
              class="page-link"
              @click="changePage(restaurants.current_page - 1)"
              :disabled="!restaurants.prev_page_url"
            >
              Previous
            </button>
          </li>

          <li
            class="page-item"
            :class="{'disabled': !restaurants.next_page_url}"
          >
            <button
              class="page-link"
              @click="changePage(restaurants.current_page + 1)"
              :disabled="!restaurants.next_page_url"
            >
              Next
            </button>
          </li>
        </ul>
      </nav>
    </div>
  </div>
</template>
  
<script setup>
  import { ref, watchEffect } from "vue";
  import axios from "axios";
  import SearchForm from "./ui/SearchForm.vue";
  import Listings from "./ui/Listings.vue";

  const props = defineProps({
    translations: Object,
  });

  const loading = ref(true);
  const restaurants = ref({});
  const filters = ref({
    city: "",
    lat: null,
    long: null,
    page: 1,
    limit: 12,
    preferred: 1,
  });

  const handleSeach = (query) => {
    filters.value = {
      ...filters.value,
      ...query,
      page: 1,
      preferred: null,
    };
  };

  const changePage = (page) => {
    filters.value = {
      ...filters.value,
      page
    };
  };

  // Fetch restaurants based on query parameters
  watchEffect(async (onInvalidate) => {
    const controller = new AbortController();
    const signal = controller.signal;

    // Cancel the previous request if a new one is triggered
    onInvalidate(() => controller.abort());

    try {
      loading.value = true;
      console.log('dining search parameters', filters.value);
      const { data } = await axios.get("/api/v1/dining/restaurants", {
        params: filters.value,
        signal,
      });
      restaurants.value = data;
    } catch (error) {
      if (axios.isCancel(error)) {
        console.log("Request canceled:", error.message);
      } else {
        console.error("API error:", error);
      }
    } finally {
      loading.value = false;
    }
  });
</script>

<style scoped>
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
  