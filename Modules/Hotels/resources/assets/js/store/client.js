import axios from 'axios';
import { mapGetters } from 'vuex';

// Create a cancel token source for managing API requests
let cancelTokenSource = null;

const client = {
  namespaced: true,
  state: {
    loading: false,
    hasFilters: false,
    currency_sign: '',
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
    filters: {
      destination: null,
      city: null,
      dates: [],
      adults: 2,
      childrens: 0,
      rooms: 1,
      priceRange: [0, 0],
      selectedPropertyTypes: [],
      selectedRatings: [],
      selectedFacilities: [],
    },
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
      // Cancel any existing request
      if (cancelTokenSource) {
        cancelTokenSource.cancel('New request initiated');
      }
      
      // Create new cancel token
      cancelTokenSource = axios.CancelToken.source();
      
      commit('SET_STATE', { loading: true });

      try {
        console.log({
            page,
            destination: state.filters.destination,
            city: state.filters.city,
            minPrice: state.filters.priceRange[0],
            maxPrice: state.filters.priceRange[1] || (state.currency_sign === '₱' ? 63630 : 15000),
            dates: state.filters.dates.map(formatDate),
            adults: state.filters.adults,
            childrens: state.filters.childrens,
            rooms: state.filters.rooms,
            propertyType: state.filters.selectedPropertyTypes,
            ratings: state.filters.selectedRatings,
            facilities: state.filters.selectedFacilities,
          })
        const response = await axios.get('/api/hotels/search', {
          params: {
            page,
            destination: state.filters.destination,
            city: state.filters.city,
            minPrice: state.filters.priceRange[0],
            maxPrice: state.filters.priceRange[1] || (state.currency_sign === '₱' ? 63630 : 15000),
            dates: state.filters.dates.map(formatDate),
            adults: state.filters.adults,
            childrens: state.filters.childrens,
            rooms: state.filters.rooms,
            propertyType: state.filters.selectedPropertyTypes,
            ratings: state.filters.selectedRatings,
            facilities: state.filters.selectedFacilities,
          },
          cancelToken: cancelTokenSource.token,
        });

        commit('SET_STATE', {
          hotels: response.data.hotels,
          filters:{
            ...state.filters,
            priceRange:[response.data.hotels.min_price || 0, response.data.hotels.max_price],
          },
          currency_sign:response.data.hotels.currency_sign,
          propertyTypes: response.data.propertyTypes,
          facilities: response.data.facilities,
          hasFilters,
          loading: false, // Set loading to false on success
        });

      } catch (error) {
        if (axios.isCancel(error)) {
          console.log('Request cancelled:', error.message);
          // Don't set loading to false here - let the new request handle it
          return;
        }
        console.error('Error fetching hotels: asdf', error);
        commit('SET_STATE', { loading: false }); // Set loading to false on error
      } finally {
        cancelTokenSource = null; // Reset cancel token
      }
    },
    async fetchFeaturedHotels({ commit, state }) {
      try {
        const response = await axios.get('/api/hotels/all?featured=1');
        commit('SET_STATE', { 
            featuredHotels: response.data.hotels,
            filters:{
              ...state.filters,
              priceRange:[response.data.minPrice,response.data.maxPrice],
            },
            currency_sign:response.data.currency_sign
          });
      } catch (error) {
        console.error('Error fetching featured hotels:', error);
      }
    },
  },
};

export default client;

const formatDate = (date) => {
  if (!date) return null;
  const newDate = new Date(date);
  newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
  return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};