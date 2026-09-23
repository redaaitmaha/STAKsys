import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Reverb speaks the Pusher protocol, so Echo needs Pusher's client library.
window.Pusher = Pusher;

const key = import.meta.env.VITE_REVERB_APP_KEY;
const scheme = import.meta.env.VITE_REVERB_SCHEME ?? 'http';

if (key) {
    const port = Number(import.meta.env.VITE_REVERB_PORT ?? 8080);

    window.Echo = new Echo({
        broadcaster: 'reverb',
        key,
        wsHost: import.meta.env.VITE_REVERB_HOST ?? window.location.hostname,
        wsPort: port,
        wssPort: port,
        forceTLS: scheme === 'https',
        enabledTransports: ['ws', 'wss'],
    });

    // The personal push channel (badges / toast / dashboard tile) subscribes
    // in app.js; it re-runs on this event in case app.js evaluated first.
    document.dispatchEvent(new CustomEvent('echo:ready'));
}
