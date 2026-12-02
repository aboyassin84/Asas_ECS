const CACHE_NAME = 'asas-ecs-v1';
const STATIC_BASE = String(self.PWA_STATIC_BASE || new URL('./', self.location.href).href).replace(/\/$/, '');
const APP_BASE = STATIC_BASE.replace(/\/public$/, '');
const OFFLINE_URL = STATIC_BASE + '/offline.html';
const BANNER_URL = STATIC_BASE + '/pwa/notify-banner.jpg';
const ICON_URL = STATIC_BASE + '/pwa/notify-icon.png';
const BADGE_URL = STATIC_BASE + '/pwa/notify-badge.png';

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll([OFFLINE_URL, BANNER_URL, ICON_URL])).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key)))
        ).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);
    if (url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(async () => {
                const cached = await caches.match(OFFLINE_URL);
                return cached || new Response('Offline', { status: 503, statusText: 'Offline' });
            })
        );
    }
});

self.addEventListener('push', (event) => {
    let payload = {
        title: 'شركة أساس',
        body: 'لديك إشعار جديد في منظومة المراسلات',
        url: APP_BASE + '/',
        notification_id: null,
    };

    if (event.data) {
        try {
            const incoming = event.data.json();
            payload.title = incoming.title || payload.title;
            payload.body = incoming.body || payload.body;
            payload.url = incoming.url || payload.url;
            payload.notification_id = incoming.notification_id || null;
        } catch (error) {
            payload.body = event.data.text() || payload.body;
        }
    }

    event.waitUntil((async () => {
        const data = {
            url: payload.url,
            notification_id: payload.notification_id,
        };
        const tag = payload.notification_id ? ('ecs-' + payload.notification_id) : ('ecs-' + Date.now());
        const attempts = [
            { body: payload.body, icon: ICON_URL, badge: BADGE_URL, image: BANNER_URL, data: data, vibrate: [140, 70, 140], dir: 'rtl', lang: 'ar', tag: tag, renotify: true, silent: false },
            { body: payload.body, icon: ICON_URL, data: data, dir: 'rtl', lang: 'ar', tag: tag, renotify: true },
            { body: payload.body, data: data, dir: 'rtl', lang: 'ar' },
        ];

        for (const options of attempts) {
            try {
                await self.registration.showNotification(payload.title, options);
                break;
            } catch (error) {
                // try a simpler notification
            }
        }

        if (payload.notification_id) {
            await postStatus(payload.notification_id, 'delivered');
        }
    })());
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const data = event.notification.data || {};
    const targetUrl = new URL(data.url || (APP_BASE + '/'), self.location.origin).href;

    event.waitUntil((async () => {
        if (data.notification_id) {
            await postStatus(data.notification_id, 'opened');
        }

        const windows = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        for (const client of windows) {
            if ('focus' in client) {
                await client.focus();
                if ('navigate' in client) {
                    await client.navigate(targetUrl);
                }
                return;
            }
        }

        if (self.clients.openWindow) {
            await self.clients.openWindow(targetUrl);
        }
    })());
});

async function postStatus(notificationId, action) {
    const endpoint = action === 'delivered'
        ? `${APP_BASE}/push/notifications/${notificationId}/delivered`
        : `${APP_BASE}/push/notifications/${notificationId}/opened`;

    try {
        await fetch(endpoint, {
            method: 'POST',
            credentials: 'include',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        });
    } catch (error) {
        // Tracking is best-effort.
    }
}
