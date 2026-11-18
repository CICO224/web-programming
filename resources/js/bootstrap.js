import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/*
 * Background requests (favorites, shopping-list ticks, autocomplete):
 *  - 419 "page expired" (stale CSRF token, e.g. a tab left open overnight):
 *    load the page once more to get a fresh XSRF-TOKEN cookie, then retry once.
 *  - 429 "too many requests": tell the user how long to wait (Retry-After).
 * Callers still get the error afterwards, so they can undo optimistic changes.
 */
const toast = (message) => window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'error', message } }));

window.axios.interceptors.response.use(
    (response) => response,
    async (error) => {
        const { response, config } = error;
        if (!response || !config) throw error;

        if (response.status === 419 && !config.mealmateRetried) {
            config.mealmateRetried = true;
            try {
                await window.axios.get(window.location.href, { headers: { Accept: 'text/html' }, mealmateRetried: true });
                config.headers?.delete?.('X-XSRF-TOKEN'); // re-read from the fresh cookie on retry
                return await window.axios(config);
            } catch (retryError) {
                toast('Your session has expired. Please reload the page.');
                throw retryError;
            }
        }

        if (response.status === 429) {
            const seconds = parseInt(response.headers['retry-after'] ?? '', 10);
            toast(Number.isFinite(seconds) && seconds > 0
                ? `Too many tries, wait ${seconds} ${seconds === 1 ? 'second' : 'seconds'}.`
                : 'Too many tries, wait a moment.');
        }

        throw error;
    },
);
