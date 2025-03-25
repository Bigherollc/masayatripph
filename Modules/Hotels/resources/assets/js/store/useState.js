import { computed } from 'vue';
import { useStore } from 'vuex';

export default function useState() {
  const store = useStore();

  // State Bindings
  const rooms = computed(() => store.state.rooms);
  const hasFilters = computed(() => store.state.hasFilters);
  const adults = computed(() => store.state.adults);
  const childrens = computed(() => store.state.childrens);
  const loading = computed(() => store.state.loading);
  const hotels = computed(() => store.state.hotels);
  const propertyTypes = computed(() => store.state.propertyTypes);
  const featuredHotels = computed(() => store.state.featuredHotels);
  const facilities = computed(() => store.state.facilities);
  
  const destination = computed({
    get: () => store.state.destination,
    set: value => store.commit('SET_STATE', { destination: value }),
  });

  const city = computed({
    get: () => store.state.city,
    set: value => store.commit('SET_STATE', { city: value }),
  });

  const dates = computed({
    get: () => store.state.dates,
    set: value => store.commit('SET_STATE', { dates: value }),
  });

  const priceRange = computed({
    get: () => store.state.priceRange,
    set: value => store.commit('SET_STATE', { priceRange: value }),
  });

  const selectedFacilities = computed({
    get: () => store.state.selectedFacilities,
    set: value => store.commit('SET_STATE', { selectedFacilities: value }),
  });

  const selectedPropertyTypes = computed({
    get: () => store.state.selectedPropertyTypes,
    set: value => store.commit('SET_STATE', { selectedPropertyTypes: value }),
  });

  const selectedRatings = computed({
    get: () => store.state.selectedRatings,
    set: value => store.commit('SET_STATE', { selectedRatings: value }),
  });

  // Actions
  const searchHotels = (hasFilters = false, page = 1) => store.dispatch('fetchHotels', { hasFilters, page });

  const getFeaturedHotels = () => store.dispatch('fetchFeaturedHotels');

  const resetFilters = () => {
    store.commit('SET_STATE', {
      priceRange: [0, 15000],
      selectedPropertyTypes: [],
      selectedRatings: [],
      selectedFacilities: []
    });

    searchHotels();
  };

  const setOccupancy = (key, amount) => {
    const current = store.state[key];
    if (typeof current === 'number') {
      store.commit('SET_STATE', { [key]: current + amount });
    }
  };

  return {
    // State
    destination,
    city,
    dates,
    rooms,
    hasFilters,
    adults,
    childrens,
    loading,
    priceRange,
    hotels,
    facilities,
    propertyTypes,
    featuredHotels,
    selectedFacilities,
    selectedPropertyTypes,
    selectedRatings,

    // Actions
    searchHotels,
    getFeaturedHotels,
    resetFilters,
    setOccupancy,
  };
}
