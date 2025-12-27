import axios from 'axios';

const API_BASE = '/api/transport-wizard';

export const transportApi = {
    // Get Google Maps configuration
    getMapConfig: async () => {
        const response = await axios.get(`${API_BASE}/map-config`);
        return response.data;
    },

    // Get all vehicles
    getVehicles: async (params = {}) => {
        const response = await axios.get(`${API_BASE}/vehicles`, { params });
        return response.data;
    },

    // Get vehicle details
    getVehicle: async (id) => {
        const response = await axios.get(`${API_BASE}/vehicles/${id}`);
        return response.data;
    },

    // Check service area
    checkServiceArea: async (data) => {
        const response = await axios.post(`${API_BASE}/check-service-area`, data);
        return response.data;
    },

    // Calculate estimate
    calculateEstimate: async (data) => {
        const response = await axios.post(`${API_BASE}/calculate-estimate`, data);
        return response.data;
    },

    // Get available vehicles for date/time
    getAvailableVehicles: async (data) => {
        const response = await axios.post(`${API_BASE}/available-vehicles`, data);
        return response.data;
    },

    // Create booking
    createBooking: async (data) => {
        const response = await axios.post(`${API_BASE}/booking`, data);
        return response.data;
    },

    // Get booking details
    getBooking: async (id) => {
        const response = await axios.get(`${API_BASE}/booking/${id}`);
        return response.data;
    },

    // Process payment
    processPayment: async (id, data) => {
        const response = await axios.post(`${API_BASE}/booking/${id}/payment`, data);
        return response.data;
    },

    // Confirm payment
    confirmPayment: async (id, data) => {
        const response = await axios.post(`${API_BASE}/booking/${id}/confirm-payment`, data);
        return response.data;
    },

    // Get payment gateways (public endpoint)
    getPaymentGateways: async () => {
        const response = await axios.get(`${API_BASE}/payment-gateways`);
        return response.data;
    },

    // Create Airwallex payment intent
    createPaymentIntent: async (data) => {
        const response = await axios.post(`${API_BASE}/create-intent`, data);
        return response.data;
    },

    // Handle payment success
    handlePaymentSuccess: async (bookingId) => {
        const response = await axios.get(`${API_BASE}/payment-success/${bookingId}`);
        return response.data;
    },
};

export default transportApi;
