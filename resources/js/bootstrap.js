/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true
});

if (window.Echo) {
    var userIdMeta = document.querySelector('meta[name="user-id"]');
    if (userIdMeta) {
        window.Echo.private('App.Models.User.' + userIdMeta.content)
            .notification((notification) => {
                M.toast({ html: notification.title || '您有一則新通知' });

                if ('Notification' in window && Notification.permission === 'granted') {
                    new Notification('Swift Fox - ' + (notification.title || '新通知'), {
                        body: notification.reason || '',
                        icon: '/favicon.ico'
                    });
                }
            });
    }

    window.Echo.channel('bulletins')
        .listen('BulletinPublished', (event) => {
            M.toast({ html: '新公告發布: ' + event.title });

            if ('Notification' in window && Notification.permission === 'granted') {
                new Notification('Swift Fox - 新公告', {
                    body: event.title,
                    icon: '/favicon.ico'
                });
            }
        });
}
