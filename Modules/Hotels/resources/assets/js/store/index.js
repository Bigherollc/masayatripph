import { createStore } from 'vuex';

export default createStore({
  state: {
    loading: false,
    destination: null,
    dates: [],
    priceRange: [0, 15000],
    selectedPropertyTypes: [],
    selectedRatings: [],
    selectedCategories: [],
    selectedFacilities: [],
    adults: 2,
    childrens: 0,
    rooms: 1,
    hasFilters: false,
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
    showDatePicker: false,
    showTypeAhead: false,
    showOccupancy: false,
    mouseOveredDestination: {},
    selectedDestination: {},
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
    SET_LOADING(state, value) {
      state.loading = value;
    },
    SET_DESTINATION(state, destination) {
      state.destination = destination;
    },
    SET_DATES(state, dates) {
      state.dates = dates;
    },
    SET_PRICE_RANGE(state, range) {
      state.priceRange = range;
    },
    SET_HOTELS(state, hotels) {
      state.hotels = hotels;
    },
    SET_FACILITIES(state, facilities) {
      state.facilities = facilities;
    },
    SET_FEATURED_HOTELS(state, hotels) {
      state.featuredHotels = hotels;
    },
    SET_PROPERTY_TYPES(state, propertyTypes) {
      state.propertyTypes = propertyTypes
    },
    SET_FILTERS(state, filters) {
      Object.assign(state, filters);
      // state.selectedPropertyTypes = filters.propertyTypes || [];
      // state.selectedRatings = filters.ratings || [];
      // state.selectedFacilities = filters.facilities || [];
      // state.hasFilters = filters.hasFilters || false;
    },
    SET_OCCUPANCY(state, occupancy) {
      Object.assign(state, occupancy);
    },
    TOGGLE_DATE_PICKER(state) {
      state.showDatePicker = !state.showDatePicker;
    },
    HIDE_DATE_PICKER(state) {
      state.showDatePicker = false;
    },
    TOGGLE_TYPE_HEAD(state) {
      state.showTypeAhead = !state.showTypeAhead
    },
    SHOW_TYPE_AHEAD(state) {
      state.showTypeAhead = true;
    },
    HIDE_TYPE_AHEAD(state) {
      state.showTypeAhead = false;
    },
    SET_MOUSE_OVER_DESTINATION(state, destination) {
      state.mouseOveredDestination = destination;
    },
    RESET_MOUSE_OVER_DESTINATION(state) {
      state.mouseOveredDestination = {};
    },
    SELECT_DESTINATION(state, hotel) {
      state.selectedDestination = hotel;
      state.showTypeAhead = false;
      state.destination = hotel.name;
    },
    TOGGLE_OCCUPANCY(state) {
      state.showOccupancy = !state.showOccupancy;
    },
    HIDE_OCCUPANCY(state) {
      state.showOccupancy = false;
    },
    TOGGLE_FACILITY_GROUP(state, categoryId) {
      const category = state.facilities.find(cat => cat.id === categoryId);
      if (category) {
        category.checked = !category.checked;
      }
    },
    SET_HOTELS_REF(state, ref) {
      state.hotelsRef = ref;
    },
    SET_OCCUPANCY_REF(state, ref) {
      state.occupancyRef = ref;
    },
    SET_SELECTED_PROPERTY_TYPES(state, propertyTypes) {
      state.selectedPropertyTypes = propertyTypes;
    },
  },

  actions: {
    async fetchHotels({ commit, state }, { page = 1, hasFilters = false }) {
      commit('SET_STATE', { loading: true });

      try {
        const response = await axios.get('/api/hotels/search', {
          params: {
            page,
            destination: state.destination,
            minPrice: state.priceRange[0],
            maxPrice: state.priceRange[1],
            dates: state.dates,
            adults: state.adults,
            childrens: state.childrens,
            rooms: state.rooms,
            propertyType: state.selectedPropertyTypes,
            ratings: state.selectedRatings,
            facilities: state.selectedFacilities,
          },
        });

        const facilities = response.data.facilities.map(category => ({
          ...category,
          checked: false,
          facility: Array.isArray(category.facility) 
            ? category.facility.map(facility => ({
                ...facility,
                checked: false,
              }))
            : [],
        }));

        commit('SET_STATE', {
          hotels: response.data.hotels,
          propertyTypes: response.data.propertyTypes,
          selectedPropertyTypes: state.selectedPropertyTypes, 
          selectedRatings: state.selectedRatings,
          selectedFacilities: state.selectedFacilities,
          hasFilters,
          facilities,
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
        commit('SET_FEATURED_HOTELS', response.data.hotels);
      } catch (error) {
        console.error('Error fetching featured hotels:', error);
      }
    },

    updateOccupancyCount({ commit }, value) {
      commit('SET_OCCUPANCY', value);
    },

    toggleDatePicker({ commit }) {
      commit('TOGGLE_DATE_PICKER');
    },

    handleEscapeKey({ commit, state }, event) {
      if (event.key === 'Escape' && state.showDatePicker) {
        commit('HIDE_DATE_PICKER');
      }
    },

    toggleTypeAheadBlur({ commit }) {
      commit('TOGGLE_TYPE_HEAD');
    },

    toggleOccupancy({ commit }) {
      commit('TOGGLE_OCCUPANCY');
    },

    handleDestinationMouseover({ commit }, destination) {
      commit('SET_MOUSE_OVER_DESTINATION', destination);
    },

    handleDestinationMouseleave({ commit }) {
      commit('RESET_MOUSE_OVER_DESTINATION');
    },

    handleDestinationClick({ commit }, hotel) {
      commit('SELECT_DESTINATION', hotel);
    },

    handleClickShowOccupancy({ commit }) {
      commit('TOGGLE_OCCUPANCY');
    },

    toggleFacilityGroup({ commit }, categoryId) {
      commit('TOGGLE_FACILITY_GROUP', categoryId);
    },

    resetFilters({ commit }) {
      commit('SET_STATE', {
        destination: null,
        dates: [new Date(), new Date(new Date().setDate(new Date().getDate() + 1))],
        priceRange: [0, 15000],
        selectedPropertyTypes: [],
        selectedRatings: [],
        selectedCategories: [],
        selectedFacilities: [],
        adults: 2,
        childrens: 0,
        rooms: 1,
        hasFilters: false,
      });
    },

    hideDatePicker({ commit }) {
      commit('HIDE_DATE_PICKER');
    },

    hideOccupancy() {
      commit('HIDE_DATE_PICKER');
    },

    setDates({ commit }, dates) {
      commit('SET_DATES', dates);
    },

    setDestination({ commit }, destination) {
      commit('SET_DESTINATION', destination);
    },

    setOccupancy({ commit }, occupancy) {
      commit('SET_OCCUPANCY', occupancy);
    },

    setSelectedPropertyTypes({ commit }, value) {
      commit("SET_STATE", { selectedPropertyTypes: value });
    },

    setPriceRange({ commit }, priceRange) {
      commit('SET_PRICE_RANGE', priceRange);
    },
    
    setSelectedFacilities({ commit }, value) {
      commit('SET_STATE', { selectedFacilities: value });
    },
  },
});
