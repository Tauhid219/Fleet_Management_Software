import axios from 'axios';

// Set REACT_APP_API_URL in .env.local when the API is somewhere else.
export const api = axios.create({
    baseURL: process.env.REACT_APP_API_URL || 'http://localhost:8000/api',
    headers: { Accept: 'application/json' },
});

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

// The API answers 401 when the token is missing, expired or no longer valid.
api.interceptors.response.use(undefined, (error) => {
    if (error.response?.status === 401) {
        localStorage.removeItem('token');
        window.location.assign('/');
        return new Promise(() => {}); // the page is being left, so no caller has to handle this
    }
    return Promise.reject(error);
});

/** What to tell the user about a failed request. */
export function errorText(error) {
    if (!error.response) {
        return 'The server cannot be reached. Please try again.';
    }
    const { errors, message } = error.response.data ?? {};
    return errors ? Object.values(errors).flat().join(' ') : message || 'Something went wrong!';
}
