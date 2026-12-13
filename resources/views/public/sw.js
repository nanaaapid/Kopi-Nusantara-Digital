const CACHE_NAME = 'kopinusantara-v1';

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => cache.add('/'))
    );

    self.skipWaiting();
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(
                keys
                    .filter(key => key !== CACHE_NAME)
                    .map(key => caches.delete(key))
            )
        )
    );

    self.clients.claim();
});

self.addEventListener('fetch', event => {

    const request = event.request;
    const url = new URL(request.url);

    if (
        request.method === 'GET' &&
        url.origin === self.location.origin &&
        url.pathname === '/harvests'
    ) {

        event.respondWith(
            fetch(request)
                .then(response => {

                    if (response.ok) {
                        const copy = response.clone();

                        caches.open(CACHE_NAME).then(cache => {
                            cache.put(request, copy);
                        });
                    }

                    return response;
                })
                .catch(async () => {

                    const cached = await caches.match(request);

                    if (cached) {
                        return cached;
                    }

                    return caches.match('/');
                })
        );

    }

});

self.addEventListener('message', event => {

    if (event.data?.type === 'CLEAR_APP_CACHE') {

        event.waitUntil(
            caches.delete(CACHE_NAME)
        );

    }

});
