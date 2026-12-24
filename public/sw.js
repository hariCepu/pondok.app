const CACHE_VERSION = 'pondok-pwa-v2';
const STATIC_CACHE = `${CACHE_VERSION}-static`;
const OFFLINE_URL = '/offline.html';

const PRECACHE_URLS = [
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/maskable-512.png',
    '/icons/apple-touch-icon.png',
    '/icons/favicon-32.png',
    '/favicon.ico',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => {
                // Jangan langsung skipWaiting saat update agar sesi & halaman admin tidak terputus.
                // Worker baru diaktifkan setelah pengguna menyetujui banner update.
            })
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(
                keys
                    .filter((key) => key !== STATIC_CACHE)
                    .map((key) => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

function isCacheableStaticAsset(url) {
    if (url.origin !== self.location.origin) {
        return false;
    }

    const path = url.pathname;

    if (
        path.startsWith('/admin') ||
        path.startsWith('/api/') ||
        path.startsWith('/livewire') ||
        path.startsWith('/storage/') ||
        path.startsWith('/portal') ||
        path.startsWith('/login') ||
        path.startsWith('/tamu') ||
        path.endsWith('.php')
    ) {
        return false;
    }

    return path === '/manifest.webmanifest' ||
        path === '/favicon.ico' ||
        path.startsWith('/icons/') ||
        path.startsWith('/css/') ||
        path.startsWith('/js/') ||
        path.startsWith('/fonts/') ||
        path.startsWith('/build/');
}

self.addEventListener('fetch', (event) => {
    const request = event.request;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    // Navigasi halaman admin: network-only. Jangan pernah cache HTML/data privat.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(async () => {
                const offlinePage = await caches.match(OFFLINE_URL);

                return offlinePage || new Response(
                    '<!doctype html><meta charset="utf-8"><title>Offline</title><body style="font-family:system-ui;padding:2rem"><h1>Koneksi tidak tersedia</h1><p>Data admin tidak tersedia saat offline.</p></body>',
                    {
                        status: 503,
                        headers: { 'Content-Type': 'text/html; charset=utf-8' },
                    }
                );
            })
        );

        return;
    }

    if (!isCacheableStaticAsset(url)) {
        return;
    }

    event.respondWith(
        caches.match(request).then((cachedResponse) => {
            const networkFetch = fetch(request)
                .then((response) => {
                    if (
                        response &&
                        response.ok &&
                        response.type === 'basic' &&
                        !response.headers.has('set-cookie') &&
                        (response.headers.get('content-type') || '').match(/^(text\/css|application\/javascript|text\/javascript|image\/|font\/|application\/manifest\+json|application\/json)/i)
                    ) {
                        const responseCopy = response.clone();
                        caches.open(STATIC_CACHE).then((cache) => cache.put(request, responseCopy));
                    }

                    return response;
                })
                .catch(() => cachedResponse);

            return cachedResponse || networkFetch;
        })
    );
});
