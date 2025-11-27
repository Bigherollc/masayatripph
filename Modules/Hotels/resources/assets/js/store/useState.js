import { computed } from 'vue';
import { useStore } from 'vuex';

export default function useState() {
  const store = useStore();

  // State Bindings (Scoped to the client store)
  const loading = computed(() => store.state.client.loading);
  const hasFilters = computed(() => store.state.client.hasFilters);
  const currencysign = computed(() => store.state.client.currency_sign);

  // Computed properties for filters
  const rooms = computed(() => store.state.client.filters.rooms);  
  const adults = computed(() => store.state.client.filters.adults);
  const childrens = computed(() => store.state.client.filters.childrens);
  
  // Computed properties for hotel data
  const hotels = computed(() => store.state.client.hotels);  
  const propertyTypes = computed(() => store.state.client.propertyTypes);
  const featuredHotels = computed(() => store.state.client.featuredHotels);
  const facilities = computed(() => store.state.client.facilities);

  const destination = computed({
    get: () => store.state.client.filters.destination,
    set: (value) => store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, destination: value } }),
  });

  const city = computed({
    get: () => store.state.client.filters.city,
    set: (value) => store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, city: value } }),
  });

  const dates = computed({
    get: () => store.state.client.filters.dates,
    set: (value) => store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, dates: value } }),
  });

  const priceRange = computed({
    get: () => store.state.client.filters.priceRange,
    set: (value) => store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, priceRange: value } }),
  });

  const selectedFacilities = computed({
    get: () => store.state.client.filters.selectedFacilities,
    set: (value) => store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, selectedFacilities: value } }),
  });

  const selectedPropertyTypes = computed({
    get: () => store.state.client.filters.selectedPropertyTypes,
    set: (value) => store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, selectedPropertyTypes: value } }),
  });

  const selectedRatings = computed({
    get: () => store.state.client.filters.selectedRatings,
    set: (value) => store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, selectedRatings: value } }),
  });

  // Actions (Scoped to the client store)
  const searchHotels = (hasFilters = false, page = 1) => store.dispatch('client/fetchHotels', { hasFilters, page });

  const getFeaturedHotels = () => store.dispatch('client/fetchFeaturedHotels');

  const resetFilters = () => {
    store.commit('client/SET_STATE', {
      filters: {
        ...store.state.client.filters,
        priceRange: [0, 15000],
        selectedPropertyTypes: [],
        selectedRatings: [],
        selectedFacilities: [],
      },
    });

    searchHotels();
  };

  const setOccupancy = (key, amount) => {
    const current = store.state.client.filters[key];
    if (typeof current === 'number') {
      store.commit('client/SET_STATE', { filters: { ...store.state.client.filters, [key]: current + amount } });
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
    currencysign,

    // Actions
    searchHotels,
    getFeaturedHotels,
    resetFilters,
    setOccupancy,
  };
}
