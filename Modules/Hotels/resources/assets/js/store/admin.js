import axios from 'axios';

const admin = {
    namespaced: true,
    state: {
        loading: false,
        hotels: [],
        filters: {
            search: '',
            status: 'all',
            featured: 'all',
            propertyType: 'all',
        },
        pagination: {
            current_page: 1,
            last_page: 1,
            total: 0,
            perPage: 10,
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
        SET_PAGINATION(state, payload) {
            state.pagination = { ...state.pagination, ...payload };
        },
    },
    actions: {
        async fetchHotels({ commit, state }, payload = {}) {
            commit('SET_STATE', { loading: true });

            // Update filters from payload
            const newFilters = { ...state.filters };
            let filtersChanged = false;
            ['search', 'status', 'featured', 'propertyType'].forEach(key => {
                if (payload[key] !== undefined) {
                    newFilters[key] = payload[key];
                    filtersChanged = true;
                }
            });
            if (filtersChanged) {
                commit('SET_STATE', { filters: newFilters });
            }

            // Update pagination from payload
            if (payload.page || payload.perPage) {
                commit('SET_PAGINATION', {
                    current_page: payload.page || state.pagination.current_page,
                    perPage: payload.perPage || state.pagination.perPage
                });
            }

            try {
                const response = await axios.get('/api/admin/hotel/fetch', {
                    params: {
                        search: state.filters.search,
                        status: state.filters.status,
                        featured: state.filters.featured,
                        propertyType: state.filters.propertyType,

                        perPage: state.pagination.perPage,
                        page: state.pagination.current_page,
                    },
                });

                const { data, current_page, last_page, total, per_page } = response.data;

                commit('SET_STATE', {
                    hotels: data,
                    pagination: {
                        current_page,
                        last_page,
                        total,
                        perPage: state.pagination.perPage || per_page,
                    },
                });
            } catch (error) {
                // Throw error to be handled in the component
                throw error;
            } finally {
                commit('SET_STATE', { loading: false });
            }
        },
        async setFeatured({ state, commit }, hotelId) {
            commit('SET_STATE', { loading: true });

            try {
                await axios.put(`/api/admin/hotel/set-feature/${hotelId}`);
                const updatedHotel = state.hotels.find(hotel => hotel.encrypted_id === hotelId);

                const updatedHotels = state.hotels.map(hotel =>
                    hotel.id === updatedHotel.id
                        ? { ...hotel, isFeatured: !updatedHotel.isFeatured }
                        : hotel
                );

                commit('SET_STATE', {
                    hotels: [...updatedHotels],
                });
            } catch (error) {
                throw error;
            } finally {
                commit('SET_STATE', { loading: false });
            }
        },
        async setStatus({ state, commit }, hotelId) {
            commit('SET_STATE', { loading: true });

            try {
                await axios.put(`/api/admin/hotel/set-status/${hotelId}`);
                const updatedHotel = state.hotels.find(hotel => hotel.encrypted_id === hotelId);

                const updatedHotels = state.hotels.map(hotel =>
                    hotel.id === updatedHotel.id
                        ? { ...hotel, status: updatedHotel.status ? 0 : 1 }
                        : hotel
                );

                commit('SET_STATE', {
                    hotels: [...updatedHotels],
                });
            } catch (error) {
                throw error;
            } finally {
                commit('SET_STATE', { loading: false });
            }
        },
        async delete({ commit, dispatch }, hotelIds) {
            commit('SET_STATE', { loading: true });

            try {
                let ids = Array.isArray(hotelIds) ? hotelIds : [hotelIds];
                ids = ids.filter(id => !!id);

                if (ids.length === 0) {
                    throw new Error('No hotel ID(s) provided.');
                }

                if (ids.length === 1) {
                    await axios.delete(`/api/admin/hotel/${ids[0]}`);
                } else {
                    await axios.delete(`/api/admin/hotel/bulk-delete/${ids.join(',')}`);
                }

                dispatch('fetchHotels');
            } catch (error) {
                throw error;
            } finally {
                commit('SET_STATE', { loading: false });
            }
        },
        updateFilter({ commit, dispatch }, { key, value }) {
            commit('SET_STATE', { key, value });
            dispatch('fetchHotels');
        },
        resetFilters({ commit, dispatch }) {
            commit('SET_STATE', {
                filters: {
                    search: '',
                    status: 'all',
                    featured: 'all',
                    propertyType: 'all',
                }
            });
            dispatch('fetchHotels');
        },
    },
    getters: {
        hotels: (state) => state.hotels,
        filters: (state) => state.filters,
        pagination: (state) => state.pagination,
        isLoading: (state) => state.loading,
    },
};

export default admin;