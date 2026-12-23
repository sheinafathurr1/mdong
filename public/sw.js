/*
 * Service worker SIHIR KRIYA.
 *
 * Prinsip:
 * - Halaman (HTML) SELALU diambil dari jaringan karena berisi data login & token CSRF.
 *   Jika jaringan putus, tampilkan halaman offline.html.
 * - Request selain GET (submit form, upload, hapus) tidak pernah disentuh.
 * - Aset statis (ikon, CSS/JS/font dari CDN) disimpan agar aplikasi terbuka lebih cepat.
 * - Foto di /storage disimpan terbatas (cache-first) supaya galeri cepat dimuat ulang.
 *
 * Naikkan VERSION setiap kali isi PRECACHE atau logika di file ini berubah.
 */
const VERSION = 'v3';
const STATIC_CACHE = `sihir-static-${VERSION}`;
const RUNTIME_CACHE = `sihir-runtime-${VERSION}`;
const IMAGE_CACHE = `sihir-images-${VERSION}`;
const MAX_IMAGES = 80;

const BASE = new URL(self.registration.scope).pathname; // biasanya "/"
const OFFLINE_URL = `${BASE}offline.html`;
const PRECACHE = [
    OFFLINE_URL,
    `${BASE}manifest.json`,
    `${BASE}icons/icon-192.png`,
    `${BASE}icons/icon-512.png`,
    `${BASE}icons/favicon-32.png`,
    `${BASE}brand/sihir-kriya-putih.webp`,
    `${BASE}fonts/onest-var.woff2`,
    `${BASE}fonts/bricolage-sihir.woff2`,
];

const CDN_HOSTS = ['cdn.jsdelivr.net', 'fonts.googleapis.com', 'fonts.gstatic.com'];
const STATIC_EXT = /\.(?:css|js|woff2?|ttf|png|jpe?g|webp|gif|svg|ico)$/i;
const IMAGE_EXT = /\.(?:png|jpe?g|webp|gif)$/i;

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then((cache) => cache.addAll(PRECACHE))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil((async () => {
        const keep = [STATIC_CACHE, RUNTIME_CACHE, IMAGE_CACHE];
        const names = await caches.keys();
        await Promise.all(
            // Hapus cache versi lama, termasuk cache dari nama lama aplikasi (prata-*).
            names.filter((name) => (name.startsWith('sihir-') || name.startsWith('prata-')) && !keep.includes(name))
                .map((name) => caches.delete(name))
        );
        if (self.registration.navigationPreload) {
            await self.registration.navigationPreload.enable();
        }
        await self.clients.claim();
    })());
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    const url = new URL(request.url);
    const sameOrigin = url.origin === self.location.origin;

    // 1. Navigasi halaman: jaringan dulu, offline.html jika gagal. Tidak pernah disimpan.
    if (request.mode === 'navigate') {
        event.respondWith(networkFirstPage(event));
        return;
    }

    // 2. Aset CDN (Bootstrap, ikon, font, editor): tampilkan dari cache, perbarui di belakang.
    if (CDN_HOSTS.includes(url.hostname)) {
        event.respondWith(staleWhileRevalidate(request, RUNTIME_CACHE));
        return;
    }

    if (!sameOrigin) return;

    // 3. Foto unggahan (nama file unik): cache-first dengan batas jumlah.
    if (url.pathname.startsWith(`${BASE}storage/`)) {
        if (IMAGE_EXT.test(url.pathname)) {
            event.respondWith(cacheFirstImage(request));
        }
        return; // PDF/PPT slide dll. langsung dari jaringan
    }

    // 4. Aset statis milik aplikasi (ikon, manifest, css/js di public).
    if (STATIC_EXT.test(url.pathname) || url.pathname === `${BASE}manifest.json`) {
        event.respondWith(staleWhileRevalidate(request, STATIC_CACHE));
    }
    // Selain itu (mis. export Excel, endpoint lain): biarkan browser menanganinya.
});

async function networkFirstPage(event) {
    try {
        const preload = await event.preloadResponse;
        if (preload) return preload;
        return await fetch(event.request);
    } catch (error) {
        const cache = await caches.open(STATIC_CACHE);
        const offline = await cache.match(OFFLINE_URL);
        return offline || Response.error();
    }
}

async function staleWhileRevalidate(request, cacheName) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request);
    const network = fetch(request)
        .then((response) => {
            if (response && (response.ok || response.type === 'opaque')) {
                cache.put(request, response.clone());
            }
            return response;
        })
        .catch(() => undefined);

    if (cached) return cached;
    const response = await network;
    return response || Response.error();
}

async function cacheFirstImage(request) {
    const cache = await caches.open(IMAGE_CACHE);
    const cached = await cache.match(request);
    if (cached) return cached;

    try {
        const response = await fetch(request);
        if (response && response.ok) {
            await cache.put(request, response.clone());
            trimCache(cache, MAX_IMAGES);
        }
        return response;
    } catch (error) {
        return Response.error();
    }
}

async function trimCache(cache, maxEntries) {
    const keys = await cache.keys();
    if (keys.length <= maxEntries) return;
    await Promise.all(keys.slice(0, keys.length - maxEntries).map((key) => cache.delete(key)));
}
