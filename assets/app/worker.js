/* Store only the offline document and this small allowlist of public theme assets. */
const config = self.pezeshketWorker;
const allowed = new Set(config.assets);
const limit = 12;
async function clean() {
    const keys = await caches.keys();
    await Promise.all(keys.filter(key => key.startsWith(config.prefix) && (!config.enabled || key !== config.cache)).map(key => caches.delete(key)));
}
self.addEventListener('install', event => {
    if (!config.enabled) return;
    event.waitUntil((async () => {
        const cache = await caches.open(config.cache);
        await Promise.all([...config.assets, config.offline].map(async url => {
            const response = await fetch(url, {credentials: 'omit', cache: 'reload'});
            if (!response.ok || response.redirected || /private|no-store/i.test(response.headers.get('Cache-Control') || '') && url !== config.offline) {
                throw new Error('Offline asset unavailable');
            }
            await cache.put(url, response);
        }));
    })());
});
self.addEventListener('activate', event => event.waitUntil((async () => {
    await clean();
    if (!config.enabled) await self.registration.unregister();
    else await self.clients.claim();
})()));
self.addEventListener('message', event => {
    if (event.data?.type === 'ACTIVATE_PEZESHKET_UPDATE') self.skipWaiting();
});
self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);
    if (!config.enabled || request.method !== 'GET' || url.origin !== self.location.origin || request.headers.has('Authorization')) return;
    if (allowed.has(url.href)) {
        event.respondWith((async () => {
            const cache = await caches.open(config.cache);
            const cached = await cache.match(url.href);
            if (cached) return cached;
            const response = await fetch(request, {credentials: 'omit'});
            if (response.ok && !response.redirected && !/private|no-store/i.test(response.headers.get('Cache-Control') || '')) {
                await cache.put(url.href, response.clone());
                const keys = await cache.keys();
                if (keys.length > limit) await cache.delete(keys[0]);
            }
            return response;
        })());
    } else if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(async () => {
            const fallback = await caches.match(config.offline);
            return fallback || new Response('اتصال اینترنت برقرار نیست.', {status:503, headers:{'Content-Type':'text/plain; charset=utf-8'}});
        }));
    }
});

self.addEventListener('push', event => {
    if (!config.enabled) return;
    let data = {};
    try { data = event.data?.json() || {}; } catch { return; }
    if (!data || typeof data.title !== 'string' || typeof data.url !== 'string') return;
    const target = new URL(data.url, self.location.origin);
    if (target.protocol !== 'https:' || ![self.location.hostname, 'web.pezeshket.com'].includes(target.hostname)) return;
    const artwork = value => {
        if (typeof value !== 'string' || !value) return '';
        try {
            const url = new URL(value);
            return url.protocol === 'https:' && !url.username && !url.password ? url.href : '';
        } catch { return ''; }
    };
    event.waitUntil(self.registration.showNotification(data.title.slice(0, 100), {
        body: String(data.body || '').slice(0, 200),
        icon: artwork(data.icon) || config.icon,
        ...(artwork(data.image) ? {image: artwork(data.image)} : {}),
        badge: config.badge,
        dir: 'rtl', lang: 'fa',
        tag: String(data.tag || '').slice(0, 80),
        data: {url: target.href}
    }));
});

self.addEventListener('notificationclick', event => {
    event.notification.close();
    const url = event.notification.data?.url;
    if (!url) return;
    event.waitUntil((async () => {
        const windows = await self.clients.matchAll({type: 'window', includeUncontrolled: true});
        const existing = windows.find(client => client.url === url);
        if (existing) return existing.focus();
        return self.clients.openWindow(url);
    })());
});
