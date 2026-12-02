import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
const baseURL = import.meta.env.DEV ? '/api' : '/zalbena/api';
window.axios.defaults.baseURL = baseURL;
window.axios.defaults.withCredentials = true;
window.axios.defaults.withXSRFToken = true;

const basePath = import.meta.env.VITE_API_BASE_URL || (import.meta.env.DEV ? '' : '/zalbena');
let isRedirecting = false;

// Prefer Axios's live XSRF-TOKEN cookie (automatically refreshed by Laravel after login/session regeneration).
// Only fall back to the meta csrf-token when no XSRF-TOKEN cookie is present.
window.axios.interceptors.request.use(config => {
    const hasXsrfCookie = document.cookie.split('; ').some(c => c.startsWith('XSRF-TOKEN='));
    if (!hasXsrfCookie) {
        const token = document.head.querySelector('meta[name="csrf-token"]');
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token.content;
        }
    } else if (config.headers && config.headers['X-CSRF-TOKEN']) {
        delete config.headers['X-CSRF-TOKEN'];
    }
    return config;
});

// Response interceptor for global error handling
window.axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response) {
            switch (error.response.status) {
                case 401:
                    // Unauthenticated - redirect to login (unless already there)
                    if (!isRedirecting && !window.location.pathname.includes('/login')) {
                        isRedirecting = true;
                        console.warn('Неаутентификован корисник, редирект на login страницу');
                        window.location.replace(`${basePath}/login`);
                    }
                    break;
                case 419:
                    // CSRF token mismatch - session expired, redirect to login with full reload
                    if (!isRedirecting) {
                        isRedirecting = true;
                        console.warn('CSRF token неподударање, редирект на login страницу');
                        window.location.replace(`${basePath}/login`);
                    }
                    break;
                case 403:
                    // Forbidden
                    console.warn('Забрањен приступ - корисник нема дозволу');
                    window.dispatchEvent(new CustomEvent('app:toast', {
                        detail: {
                            message: 'Немате дозволу за извршавање ове акције.',
                            type: 'error'
                        }
                    }));
                    break;
            }
        } else if (error.request) {
            // Network error
            console.error('Грешка мреже:', error.request);
        }
        return Promise.reject(error);
    }
);
