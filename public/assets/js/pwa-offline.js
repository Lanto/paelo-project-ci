/**
 * PwaOffline — shared IndexedDB + Background Sync helpers for offline inspection mode.
 * Exposed as window.PwaOffline. Loaded by app-bo.blade.php before any inline PWA scripts.
 */
(function (global) {
    'use strict';

    var DB_NAME = 'paelo_offline_v1';

    var DB_STORES = [
        { name: 'conform_queue',          opts: { keyPath: 'id',       autoIncrement: true } },
        { name: 'conform_states',         opts: { keyPath: 'stateKey'                      } },
        { name: 'nc_queue',               opts: { keyPath: 'id',       autoIncrement: true } },
        { name: 'nc_states',              opts: { keyPath: 'detailId'                      } },
        { name: 'complete_queue',         opts: { keyPath: 'id',       autoIncrement: true } },
        { name: 'inspections_sync_queue', opts: { keyPath: 'id'                            } },
        { name: 'inspections_meta',       opts: { keyPath: 'key'                           } },
        { name: 'details_queue',          opts: { keyPath: 'id',       autoIncrement: true } },
    ];

    var SYNC_TAGS = [
        'sync-conform-updates',
        'sync-nc-updates',
        'sync-complete-inspection',
        'sync-details-updates',
    ];

    var QUEUE_STORES = ['conform_queue', 'nc_queue', 'complete_queue', 'details_queue'];

    function ensureStores(db) {
        DB_STORES.forEach(function (s) {
            if (!db.objectStoreNames.contains(s.name))
                db.createObjectStore(s.name, s.opts);
        });
    }

    /**
     * Ouvre la DB IndexedDB de façon défensive :
     * - probe sans version pour détecter l'état actuel
     * - vérifie que tous les stores existent
     * - si stores manquants : upgrade automatique (version + 1)
     */
    function openDB() {
        return new Promise(function (resolve, reject) {
            var probe = indexedDB.open(DB_NAME);
            probe.onupgradeneeded = function (e) { ensureStores(e.target.result); };
            probe.onsuccess = function () {
                var db = probe.result;
                var missing = DB_STORES.filter(function (s) {
                    return !db.objectStoreNames.contains(s.name);
                });
                if (missing.length === 0) { resolve(db); return; }
                var next = db.version + 1;
                db.close();
                var upgrade = indexedDB.open(DB_NAME, next);
                upgrade.onupgradeneeded = function (e) { ensureStores(e.target.result); };
                upgrade.onsuccess = function () { resolve(upgrade.result); };
                upgrade.onerror   = function () { reject(upgrade.error); };
            };
            probe.onerror = function () { reject(probe.error); };
        });
    }

    /**
     * Vérifie si des items sont en attente dans les queues offline,
     * puis déclenche le Background Sync si nécessaire.
     * Guard: no-op si hors ligne ou SW indisponible.
     */
    function dispatchSync() {
        if (!navigator.onLine || !('serviceWorker' in navigator)) return;
        openDB().then(function (db) {
            var pending = 0;
            var checked = 0;
            QUEUE_STORES.forEach(function (store) {
                try {
                    var tx  = db.transaction(store, 'readonly');
                    var cnt = tx.objectStore(store).count();
                    cnt.onsuccess = function () {
                        if (cnt.result > 0) pending++;
                        checked++;
                        if (checked === QUEUE_STORES.length && pending > 0) {
                            _triggerSync();
                        }
                    };
                    cnt.onerror = function () { checked++; };
                } catch (e) {
                    checked++;
                }
            });
        }).catch(function () { /* ignore — DB inaccessible */ });
    }

    function _triggerSync() {
        navigator.serviceWorker.ready.then(function (reg) {
            if (reg.sync) {
                SYNC_TAGS.forEach(function (tag) {
                    reg.sync.register(tag).catch(function () {});
                });
            }
            if (navigator.serviceWorker.controller) {
                navigator.serviceWorker.controller.postMessage({ type: 'TRIGGER_SYNC_ALL' });
            }
        });
    }

    global.PwaOffline = {
        openDB:       openDB,
        dispatchSync: dispatchSync,
    };

})(window);