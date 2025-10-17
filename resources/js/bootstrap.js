import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';

//фишка от повторяющихся сообщений
window.Echo.connector.pusher.connection.bind('connected', () => {
    // Передаем Socket ID в каждый axios запрос
    axios.defaults.headers.common['X-Socket-ID'] = window.Echo.socketId();
});
