import axios from 'axios';

// Set REACT_APP_API_URL in .env.local when the backend is somewhere else.
export const API_URL = process.env.REACT_APP_API_URL || 'http://localhost/fleet_manage/backend';

axios.interceptors.request.use((config) => {
    const token = localStorage.getItem('token');
    if (token && config.url.startsWith(API_URL)) {
        config.headers.Authorization = token;
    }
    return config;
});

// The backend answers 401 when the token is missing, expired or no longer valid.
axios.interceptors.response.use(undefined, (error) => {
    if (error.response && error.response.status === 401) {
        localStorage.removeItem('token');
        window.location.assign('/');
        return new Promise(() => {}); // the page is being left, so no caller has to handle this
    }
    return Promise.reject(error);
});
