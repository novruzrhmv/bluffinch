// Game screens always come from the server, so a phone never shows a stale round.
// Only built files (their names change with every build) and the offline page are kept.
// Rename the cache when offline.html changes, or installed phones keep the old copy.
const CACHE = 'bluffinch-2';

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((cache) => cache.add('/offline.html')).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((key) => key !== CACHE).map((key) => caches.delete(key))))
            .then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET') {
        return;
    }

    // The reviewers' page asks for a password, which a browser may not show for a page fetched here.
    if (request.mode === 'navigate' && !new URL(request.url).pathname.startsWith('/reports')) {
        event.respondWith(fetch(request).catch(() => caches.match('/offline.html')));

        return;
    }

    if (new URL(request.url).pathname.startsWith('/build/assets/')) {
        event.respondWith(
            caches.match(request).then((cached) => cached ?? fetch(request).then((response) => {
                const copy = response.clone();
                response.ok && caches.open(CACHE).then((cache) => cache.put(request, copy));

                return response;
            })),
        );
    }
});
