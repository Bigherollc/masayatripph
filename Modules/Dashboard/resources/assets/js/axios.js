import axios from 'axios';

// Create axios instance with default config
const instance = axios.create({
    baseURL: '/api/v1',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
    }
});

// Add a request interceptor to add the auth token
instance.interceptors.request.use(
    config => {
        // Get the token from the meta tag
        const token = document.body.querySelector('meta[name="csrf-token"]');
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token.content;
        }

        // Get the auth token from the meta tag
        const authToken = document.body.querySelector('meta[name="auth-token"]');
        if (authToken) {
            config.headers['Authorization'] = `Bearer ${authToken.content}`;
        }

        return config;
    },
    error => {
        return Promise.reject(error);
    }
);

// Add a response interceptor to handle 401 errors
instance.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            // Redirect to login page
            // window.location.href = '/login';
            console.log('Unauthorized');
        }
        return Promise.reject(error);
    }
);

export default instance; 