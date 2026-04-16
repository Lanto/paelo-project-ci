/**
 * Service Worker - Paelo PWA Offline Support
 * Handles caching for inspection module offline mode
 */

const CACHE_VERSION = 'v4';
const STATIC_CACHE = `paelo-static-${CACHE_VERSION}`;
const PAGES_CACHE = `paelo-pages-${CACHE_VERSION}`;
const OFFLINE_PAGE = '/offline.html';

const SYNC_TAG_CONFORM   = 'sync-conform-updates';
const SYNC_TAG_NC        = 'sync-nc-updates';
const SYNC_TAG_COMPLETE  = 'sync-complete-inspection';
const SYNC_TAG_DETAILS   = 'sync-details-updates';

const STATIC_PRECACHE = [
    '/offline.html',
    '/manifest.json',
];

// ======== IndexedDB helpers ========

const DB_NAME    = 'paelo_offline_v1';
const DB_VERSION = 6;

function openDB() {
    return new Promise((resolve, reject) => {
        const req = indexedDB.open(DB_NAME, DB_VERSION);
        req.onupgradeneeded = (e) => {
            const db = e.target.result;
            if (!db.objectStoreNames.contains('conform_queue')) {
                db.createObjectStore('conform_queue', { keyPath: 'id', autoIncrement: true });
            }
            if (!db.objectStoreNames.contains('conform_states')) {
                db.createObjectStore('conform_states', { keyPath: 'stateKey' });
            }
            if (!db.objectStoreNames.contains('nc_queue')) {
                db.createObjectStore('nc_queue', { keyPath: 'id', autoIncrement: true });
            }
            if (!db.objectStoreNames.contains('nc_states')) {
                db.createObjectStore('nc_states', { keyPath: 'detailId' });
            }
            if (!db.objectStoreNames.contains('complete_queue')) {
                db.createObjectStore('complete_queue', { keyPath: 'id', autoIncrement: true });
            }
            if (db.objectStoreNames.contains('inspections_sync_queue')) {
                db.deleteObjectStore('inspections_sync_queue');
            }
            db.createObjectStore('inspections_sync_queue', { keyPath: 'id' });
            if (!db.objectStoreNames.contains('inspections_meta')) {
                db.createObjectStore('inspections_meta', { keyPath: 'key' });
            }
            // v6 : file d'attente pour la modification des détails d'inspection
            if (!db.objectStoreNames.contains('details_queue')) {
                db.createObjectStore('details_queue', { keyPath: 'id', autoIncrement: true });
            }
        };
        req.onsuccess = () => resolve(req.result);
        req.onerror = () => reject(req.error);
    });
}

function dbGetAll(storeName) {
    return openDB().then(db => new Promise((resolve, reject) => {
        const tx = db.transaction(storeName, 'readonly');
        const req = tx.objectStore(storeName).getAll();
        req.onsuccess = () => resolve(req.result);
        req.onerror = () => reject(req.error);
    }));
}

function dbDelete(storeName, key) {
    return openDB().then(db => new Promise((resolve, reject) => {
        const tx = db.transaction(storeName, 'readwrite');
        const req = tx.objectStore(storeName).delete(key);
        req.onsuccess = () => resolve();
        req.onerror = () => reject(req.error);
    }));
}

// ======== Install ========

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(STATIC_CACHE)
            .then(cache => cache.addAll(STATIC_PRECACHE))
            .then(() => self.skipWaiting())
    );
});

// ======== Activate ========

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then(keys => Promise.all(
                keys
                    .filter(k => k !== STATIC_CACHE && k !== PAGES_CACHE)
                    .map(k => caches.delete(k))
            ))
            .then(() => self.clients.claim())
    );
});

// ======== Fetch ========

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip cross-origin requests
    if (url.origin !== self.location.origin) return;

    // POST : mise à jour du statut de conformité — interceptée pour gestion offline
    if (
        request.method === 'POST' &&
        url.pathname.match(/\/detail\/[^/]+\/update-conform-status/)
    ) {
        event.respondWith(handleConformStatusRequest(request));
        return;
    }

    // Skip autres méthodes non-GET (gérées côté page)
    if (request.method !== 'GET') return;

    // Offline inspection data API — network first, cache fallback
    if (url.pathname.includes('/offline-inspection-data/')) {
        event.respondWith(networkFirstWithCache(request, PAGES_CACHE));
        return;
    }

    // Toutes les navigations HTML — network first, offline page fallback
    // Couvre les pages inspection spécifiques ET toutes les autres pages non cachées
    if (request.mode === 'navigate') {
        event.respondWith(networkFirstWithOfflineFallback(request));
        return;
    }

    // Static build assets — cache first
    if (
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/assets/') ||
        url.pathname.startsWith('/fonts/')
    ) {
        event.respondWith(cacheFirstWithNetwork(request));
        return;
    }
});

async function networkFirstWithCache(request, cacheName) {
    const cache = await caches.open(cacheName);
    try {
        const response = await fetch(request);
        if (response.ok) {
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        const cached = await cache.match(request);
        if (cached) return cached;
        return new Response(JSON.stringify({ success: false, offline: true }), {
            status: 200,
            headers: { 'Content-Type': 'application/json' },
        });
    }
}

async function networkFirstWithOfflineFallback(request) {
    const cache = await caches.open(PAGES_CACHE);
    try {
        const response = await fetch(request);
        if (response.ok) {
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        const cached = await cache.match(request);
        if (cached) return cached;
        const offlinePage = await caches.match(OFFLINE_PAGE);
        return offlinePage || new Response(
            '<h1>Hors ligne</h1><p>Page non disponible sans connexion.</p>',
            { headers: { 'Content-Type': 'text/html' } }
        );
    }
}

async function cacheFirstWithNetwork(request) {
    const cached = await caches.match(request);
    if (cached) return cached;
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(STATIC_CACHE);
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        return new Response('', { status: 408 });
    }
}

// ======== Conform Status — POST handler ========

/**
 * Intercepte les POST vers /detail/{id}/update-conform-status.
 * - Si le réseau répond OK : retourne la réponse serveur.
 * - Sinon : enfile la requête dans conform_queue + conform_states (IndexedDB),
 *   enregistre un Background Sync et retourne une réponse JSON synthétique.
 */
async function handleConformStatusRequest(request) {
    const url    = new URL(request.url);
    const cloned = request.clone();
    const body   = await cloned.text();

    try {
        const response = await fetch(request);
        if (response.ok) return response;
        throw new Error('http-' + response.status);
    } catch {
        await queueConformRequest(url, body);
        self.registration.sync.register(SYNC_TAG_CONFORM).catch(() => {});
        await notifyClients({ type: 'CONFORM_QUEUED' });

        return new Response(
            JSON.stringify({ success: true, offline: true, queued: true }),
            { status: 200, headers: { 'Content-Type': 'application/json' } }
        );
    }
}

async function queueConformRequest(url, body) {
    const db = await openDB();
    const params    = new URLSearchParams(body);
    const isConform = parseInt(params.get('is_conform') ?? '0', 10);

    // Extraire l'ID du détail depuis l'URL (/detail/22/update-conform-status)
    const match    = url.pathname.match(/\/detail\/([^/]+)\/update-conform-status/);
    const detailId = match ? match[1] : null;

    await new Promise((resolve, reject) => {
        const stores = ['conform_queue'];
        if (detailId) stores.push('conform_states');

        const tx = db.transaction(stores, 'readwrite');

        tx.objectStore('conform_queue').add({
            url:  url.toString(),
            body: body,
        });

        if (detailId) {
            tx.objectStore('conform_states').put({
                stateKey:   'detail_' + detailId,
                detailId:   detailId,
                is_conform: isConform,
            });
        }

        tx.oncomplete = resolve;
        tx.onerror    = () => reject(tx.error);
    });
}

// ======== Background Sync ========

self.addEventListener('sync', (event) => {
    if (event.tag === SYNC_TAG_CONFORM) {
        event.waitUntil(syncConformUpdates());
    }
    if (event.tag === SYNC_TAG_NC) {
        event.waitUntil(syncNcUpdates());
    }
    if (event.tag === SYNC_TAG_COMPLETE) {
        event.waitUntil(syncCompleteInspection());
    }
    if (event.tag === SYNC_TAG_DETAILS) {
        event.waitUntil(syncDetailsUpdates());
    }
});

// ---- Sync: conform status updates ----

async function syncConformUpdates() {
    const queue = await dbGetAll('conform_queue');
    const results = { success: 0, failed: 0 };

    for (const item of queue) {
        try {
            const response = await fetch(item.url, {
                method: 'POST',
                body: item.body,
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });
            if (response.ok) {
                await dbDelete('conform_queue', item.id);
                // Supprimer aussi l'entrée conform_states pour éviter qu'elle
                // ne soit réappliquée à tort lors des rechargements de page ultérieurs
                const match = item.url.match(/\/detail\/([^/]+)\/update-conform-status/);
                if (match) {
                    await dbDelete('conform_states', 'detail_' + match[1]).catch(() => {});
                }
                results.success++;
            } else {
                results.failed++;
            }
        } catch {
            results.failed++;
        }
    }

    await notifyClients({ type: 'SYNC_COMPLETE', queue: 'conform', results });
}

// ---- Sync: non-conformity saves ----

async function syncNcUpdates() {
    const queue = await dbGetAll('nc_queue');
    const results = { success: 0, failed: 0 };

    for (const item of queue) {
        try {
            const formData = new FormData();
            formData.append('_token', item.csrfToken);

            if (item.description)        formData.append('description',         item.description);
            if (item.observation_date)   formData.append('observation_date',    item.observation_date);
            if (item.deadline_date)      formData.append('deadline_date',       item.deadline_date);
            if (item.responsible_id)     formData.append('responsible_id',      item.responsible_id);
            formData.append('resolved',  item.resolved ? '1' : '0');
            if (item.resolved_by_id)     formData.append('resolved_by_id',      item.resolved_by_id);
            if (item.resolution_date)    formData.append('resolution_date',     item.resolution_date);
            if (item.resolution_comments) formData.append('resolution_comments', item.resolution_comments);

            // Reconstruct image files from base64
            if (item.non_conform_image_b64) {
                const blob = base64ToBlob(item.non_conform_image_b64);
                formData.append('non_conform_image', blob, item.non_conform_image_name || 'nc_image.jpg');
            }
            if (item.resolved_image_b64) {
                const blob = base64ToBlob(item.resolved_image_b64);
                formData.append('resolved_image', blob, item.resolved_image_name || 'resolved_image.jpg');
            }

            const response = await fetch(item.url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': item.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });
            if (response.ok) {
                await dbDelete('nc_queue', item.id);
                // Nettoyer aussi nc_states une fois la NC synchronisée
                if (item.detailId) await dbDelete('nc_states', item.detailId);
                results.success++;
            } else {
                results.failed++;
            }
        } catch {
            results.failed++;
        }
    }

    await notifyClients({ type: 'SYNC_COMPLETE', queue: 'nc', results });
}

// ---- Sync: complete inspection ----

async function syncCompleteInspection() {
    const queue = await dbGetAll('complete_queue');
    const results = { success: 0, failed: 0 };

    for (const item of queue) {
        try {
            const body = new URLSearchParams({
                _token:    item.csrfToken,
                completed: '1',
            }).toString();

            const response = await fetch(item.url, {
                method: 'POST',
                body,
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                redirect: 'manual',
            });
            // 200, 302 redirect, or opaqueredirect all mean success
            if (response.ok || response.status === 0 || response.type === 'opaqueredirect') {
                await dbDelete('complete_queue', item.id);
                results.success++;
            } else {
                results.failed++;
            }
        } catch {
            results.failed++;
        }
    }

    await notifyClients({ type: 'SYNC_COMPLETE', queue: 'complete', results });
}

// ---- Sync: inspection details (date + employee name) ----

async function syncDetailsUpdates() {
    const queue = await dbGetAll('details_queue');
    const results = { success: 0, failed: 0 };

    for (const item of queue) {
        try {
            const body = new URLSearchParams({
                _token:          item.csrfToken,
                _method:         'PUT',
                inspection_date: item.inspection_date,
                employee_name:   item.employee_name,
            }).toString();

            const response = await fetch(item.url, {
                method: 'POST',
                body,
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                redirect: 'manual',
            });
            // 200, 302 ou opaqueredirect = succès
            if (response.ok || response.status === 0 || response.type === 'opaqueredirect') {
                await dbDelete('details_queue', item.id);
                results.success++;
            } else {
                results.failed++;
            }
        } catch {
            results.failed++;
        }
    }

    await notifyClients({ type: 'SYNC_COMPLETE', queue: 'details', results });
}

// ======== Helpers ========

function base64ToBlob(dataUrl) {
    const [header, base64] = dataUrl.split(',');
    const mime = header.match(/:(.*?);/)[1];
    const binary = atob(base64);
    const array = new Uint8Array(binary.length);
    for (let i = 0; i < binary.length; i++) {
        array[i] = binary.charCodeAt(i);
    }
    return new Blob([array], { type: mime });
}

async function notifyClients(message) {
    const clients = await self.clients.matchAll({ type: 'window' });
    clients.forEach(client => client.postMessage(message));
}

// ======== Messages ========

self.addEventListener('message', (event) => {
    if (event.data?.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
    if (event.data?.type === 'PREFETCH_PAGES') {
        event.waitUntil(prefetchPages(event.data.urls || []));
    }
    if (event.data?.type === 'TRIGGER_SYNC_ALL') {
        event.waitUntil(triggerAllSyncs());
    }
});

/**
 * Pré-cache une liste de pages HTML (appel depuis la page cliente).
 * Utilisé pour rendre les pages show-all-details disponibles offline
 * sans que l'utilisateur ait besoin de les visiter manuellement.
 */
async function prefetchPages(urls) {
    if (!urls.length) return;
    const cache = await caches.open(PAGES_CACHE);
    await Promise.allSettled(
        urls.map(async (url) => {
            try {
                const response = await fetch(url, { credentials: 'include' });
                if (response.ok) {
                    await cache.put(url, response.clone());
                }
            } catch {
                // Offline ou erreur réseau — ignorer silencieusement
            }
        })
    );
}

/**
 * Déclenche toutes les syncs manuellement.
 * Fallback pour les navigateurs sans support Background Sync natif
 * et pour un déclenchement immédiat au retour en ligne.
 */
async function triggerAllSyncs() {
    await Promise.allSettled([
        syncConformUpdates(),
        syncNcUpdates(),
        syncCompleteInspection(),
        syncDetailsUpdates(),
    ]);
}
