import { createStore } from 'vuex';
import axios from "../axios";

export default createStore({
    state: {
        isLoading: false,
        filters: [
            { label: 'Custom', value: 'custom' },
            { label: 'All', value: 'all' },
            { label: 'Today', value: 'daily' },
            { label: 'This Week', value: 'weekly' },
            { label: 'This Month', value: 'monthly' },
            { label: 'This Year', value: 'yearly' }
        ],
        filter_by: 'all',
        dateRange: [],

        // Report
        reportType: 'booking',
        granularity: 'monthly',
        exportDateRange: [],
        showExportMenu: false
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
        async getStatData({ state, commit }, type = 'hotel') {
            console.log(state.filter_by, state.dateRange[1])
            if (state.filter_by === 'custom' && !state.dateRange[1]) return;

            commit('SET_STATE', { isLoading: true });
            try {
                return await axios.get(`/dashboard/${type}/get-stat-data`, {
                    params: {
                        filter_by: state.filter_by,
                        date_range: state.dateRange
                    }
                })
            } catch (error) {
                console.error('Error fetching stats:', error)
            } finally {
                commit('SET_STATE', { isLoading: false });
            }
        },

        exportFile({ state }, format) {
            const params = new URLSearchParams({
                report_type: state.reportType,
                granularity: state.granularity,
                start_date: formatDate(state.exportDateRange[0]),
                end_date: formatDate(state.exportDateRange[1]),
                format
            })

            window.open(`/api/export-report?${params.toString()}`, '_blank')
        }
    }
});

const formatDate = (date) => {
    if (!date) return null;
    const newDate = new Date(date);
    newDate.setHours(0, 0, 0, 0); // Set time to 00:00:00 (midnight)
    return newDate.toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' }); // Format as yyyy-mm-dd
};
