<template>
  <div>
    <Search />
    
    <div class="row container mx-auto py-4" style="z-index: 1">
      <div class="col-sm-12 col-lg-3 d-flex flex-column gap-4 px-0 pt-0 md:px-4 md:pt-3">
        <Filter />
      </div>

      <!-- Loading State -->
      <div class="col-sm-12 col-lg-9 p-2" v-if="loading">
        <div class="w-100 h-100 d-flex justify-content-center mt-5">
          <div class="d-flex flex-column text-center align-items-center">
            <div class="spinner-border theme" role="status" style="width: 3rem; height: 3rem">
              <span class="visually-hidden">Loading...</span>
            </div>
            <div class="fs-5 lh-1 theme my-3">Searching hotels, please wait ....</div>
          </div>
        </div>
      </div>

      <div class="col-sm-12 col-lg-9 p-2" v-else>
        <Results />
      </div>
    </div>
  </div>
</template>

<script setup>
  import { computed, onMounted } from 'vue';
  import { useStore } from 'vuex';
  import { Search, Results } from './listings';
  import Filter from './filter';

  const store = useStore();

  // Computed state from Vuex
  const loading = computed(() => store.state.loading);

  // Vuex Actions
  const searchHotels = (hasFilters = false, page = 1) => store.dispatch('fetchHotels', { page, hasFilters });
  const getFeaturedHotels = () => store.dispatch('fetchFeaturedHotels');

  onMounted(() => {
    getFeaturedHotels();
    searchHotels();
  });
</script>
