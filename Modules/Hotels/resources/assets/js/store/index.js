import { createStore } from 'vuex';

export default createStore({
  state: {
    loading: false,
    hasFilters: false,

    // Data
    hotels: {
      data: [],
      current_page: 1,
      last_page: 1,
      next_page_url: null,
      prev_page_url: null,
    },
    propertyTypes: [],
    facilities: [],
    featuredHotels: [],

    // Search
    destination: null,
    city: null,
    dates: [],
    adults: 2,
    childrens: 0,
    rooms: 1,

    // Filters
    priceRange: [0, 15000],
    selectedPropertyTypes: [],
    selectedRatings: [],
    selectedFacilities: [],
  },

  mutations: {
    SET_STATE(state, payload) {
      for (const key in payload) {
        if (state.hasOwnProperty(key)) {
          state[key] = payload[key];
        } else {
          console.warn(`State property "${key}" does not exist.`);
        }
      }
    },
  },

  actions: {
    async fetchHotels({ commit, state }, { hasFilters = false, page = 1 }) {
      commit('SET_STATE', { loading: true });

      try {
        const response = await axios.get('/api/hotels/search', {
          params: {
            page,
            destination: state.destination,
            city: state.city,
            minPrice: state.priceRange[0],
            maxPrice: state.priceRange[1],
            dates: state.dates.map(formatDate),
            adults: state.adults,
            childrens: state.childrens,
            rooms: state.rooms,
            propertyType: state.selectedPropertyTypes,
            ratings: state.selectedRatings,
            facilities: state.selectedFacilities,
          },
        });

        const updatedFacilities = response.data.facilities.map(category => ({
          ...category,
          checked: false,
          facility: Array.isArray(category.facility)
            ? category.facility.map(f => ({ ...f, checked: false }))
            : [],
        }));

        commit('SET_STATE', {
          hotels: response.data.hotels,
          propertyTypes: response.data.propertyTypes,
          facilities: updatedFacilities,
          hasFilters,
        });
      } catch (error) {
        console.error('Error fetching hotels:', error);
      } finally {
        commit('SET_STATE', { loading: false });
      }
    },

    async fetchFeaturedHotels({ commit }) {
      try {
        const response = await axios.get('/api/hotels/all?featured=1');
        commit('SET_STATE', { featuredHotels: response.data.hotels });
      } catch (error) {
        console.error('Error fetching featured hotels:', error);
      }
    },
  },
});

const formatDate = (date) => {
  if (!date) return null;
  const newDate = new Date(date);
  newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
  return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};
