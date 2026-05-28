/**
 * Couche IndexedDB pour le module inspections PWA.
 * Utilise la même DB que service-worker.js (paelo_offline_v1 v4)
 * et les mêmes stores inspections_sync_queue / inspections_meta.
 *
 * v4 : inspections_sync_queue utilise 'id' (integer) comme keyPath.
 */

const DB_NAME    = 'paelo_offline_v1';
const DB_VERSION = 5;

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
            if (db.objectStoreNames.contains('nc_states')) {
                db.deleteObjectStore('nc_states');
            }
            db.createObjectStore('nc_states', { keyPath: 'ncKey' });
            if (!db.objectStoreNames.contains('complete_queue')) {
                db.createObjectStore('complete_queue', { keyPath: 'id', autoIncrement: true });
            }
            // v4 : recréer le store avec keyPath 'id' (supprime l'ancienne version uuid)
            if (db.objectStoreNames.contains('inspections_sync_queue')) {
                db.deleteObjectStore('inspections_sync_queue');
            }
            db.createObjectStore('inspections_sync_queue', { keyPath: 'id' });
            if (!db.objectStoreNames.contains('inspections_meta')) {
                db.createObjectStore('inspections_meta', { keyPath: 'key' });
            }
        };

        req.onsuccess = () => resolve(req.result);
        req.onerror  = () => reject(req.error);
    });
}

function put(storeName, value) {
    return openDB().then(db => new Promise((resolve, reject) => {
        const tx  = db.transaction(storeName, 'readwrite');
        const req = tx.objectStore(storeName).put(value);
        req.onsuccess = () => resolve(req.result);
        req.onerror   = () => reject(req.error);
    }));
}

function get(storeName, key) {
    return openDB().then(db => new Promise((resolve, reject) => {
        const tx  = db.transaction(storeName, 'readonly');
        const req = tx.objectStore(storeName).get(key);
        req.onsuccess = () => resolve(req.result);
        req.onerror   = () => reject(req.error);
    }));
}

function getAll(storeName) {
    return openDB().then(db => new Promise((resolve, reject) => {
        const tx  = db.transaction(storeName, 'readonly');
        const req = tx.objectStore(storeName).getAll();
        req.onsuccess = () => resolve(req.result);
        req.onerror   = () => reject(req.error);
    }));
}

function remove(storeName, key) {
    return openDB().then(db => new Promise((resolve, reject) => {
        const tx  = db.transaction(storeName, 'readwrite');
        const req = tx.objectStore(storeName).delete(key);
        req.onsuccess = () => resolve();
        req.onerror   = () => reject(req.error);
    }));
}

// ── API publique ────────────────────────────────────────────────────────────

export function saveInspection(data) {
    const record = Object.assign({}, data, { sync_status: 'pending' });
    return openDB().then(db => new Promise((resolve, reject) => {
        const tx = db.transaction(['inspections_sync_queue'], 'readwrite');
        tx.objectStore('inspections_sync_queue').put(record);
        tx.oncomplete = () => resolve();
        tx.onerror    = () => reject(tx.error);
    }));
}

export async function updateSyncStatus(id, status, serverData) {
    const record = await get('inspections_sync_queue', id);
    if (!record) return;
    record.sync_status = status;
    if (serverData) record._serverData = serverData;
    await put('inspections_sync_queue', record);
}

export function getPendingInspections() {
    return getAll('inspections_sync_queue');
}

export async function getPendingCount() {
    const all = await getAll('inspections_sync_queue');
    return all.filter(r => r.sync_status === 'pending').length;
}

export function saveCsrfToken(token) {
    return put('inspections_meta', { key: 'csrfToken', value: token });
}

export function getCsrfToken() {
    return get('inspections_meta', 'csrfToken').then(r => r ? r.value : null);
}

export function clearAllData() {
    return new Promise((resolve, reject) => {
        const req = indexedDB.deleteDatabase(DB_NAME);
        req.onsuccess = () => resolve();
        req.onerror   = () => reject(req.error);
    });
}
