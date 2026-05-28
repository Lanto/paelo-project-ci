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
        { name: 'nc_states',              opts: { keyPath: 'ncKey'                         } },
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

    // ---- Pré-cache des données NC (texte + images) dans IndexedDB ----

    function _saveNcState(detailId, userInspectionId, fields) {
        var ncKey = 'detail_' + detailId + '_ui_' + userInspectionId;
        return openDB().then(function (db) {
            return new Promise(function (resolve, reject) {
                var tx = db.transaction('nc_states', 'readwrite');
                tx.objectStore('nc_states').put(Object.assign({ ncKey: ncKey, detailId: parseInt(detailId, 10) || detailId, userInspectionId: userInspectionId }, fields));
                tx.oncomplete = resolve;
                tx.onerror    = function () { reject(tx.error); };
            });
        });
    }

    function _hasPendingNc(detailId, userInspectionId) {
        return openDB().then(function (db) {
            return new Promise(function (resolve) {
                var tx  = db.transaction('nc_queue', 'readonly');
                var req = tx.objectStore('nc_queue').getAll();
                req.onsuccess = function () {
                    var id = parseInt(detailId, 10) || detailId;
                    resolve(req.result.some(function (item) {
                        var sameDetail = parseInt(item.detailId, 10) === id || item.detailId === id;
                        var sameUi    = !userInspectionId || item.userInspectionId == userInspectionId;
                        return sameDetail && sameUi;
                    }));
                };
                req.onerror = function () { resolve(false); };
            });
        }).catch(function () { return false; });
    }

    function _blobToBase64(blob) {
        return new Promise(function (resolve) {
            var reader = new FileReader();
            reader.onload = function (e) { resolve(e.target.result); };
            reader.readAsDataURL(blob);
        });
    }

    function _cacheNcItem(item) {
        var detailId         = item.detail_id;
        var userInspectionId = item.user_inspection_id;
        return _hasPendingNc(detailId, userInspectionId).then(function (hasPending) {
            if (hasPending) return; // Ne pas écraser les éditions offline en attente
            var fields = {
                description:         item.description         || '',
                observation_date:    item.observation_date     || '',
                deadline_date:       item.deadline_date        || '',
                responsible_id:      item.responsible_id       || '',
                resolved:            !!item.resolved,
                resolved_by_id:      item.resolved_by_id       || '',
                resolution_date:     item.resolution_date      || '',
                resolution_comments: item.resolution_comments  || '',
            };
            var p = Promise.resolve();
            if (item.non_conform_image) {
                p = p.then(function () {
                    return fetch(item.non_conform_image).then(function (r) {
                        if (!r.ok) return;
                        return r.blob().then(function (b) {
                            return _blobToBase64(b).then(function (b64) {
                                fields.non_conform_image_b64  = b64;
                                fields.non_conform_image_name = item.non_conform_image.split('/').pop();
                            });
                        });
                    }).catch(function () {});
                });
            }
            if (item.resolved_image) {
                p = p.then(function () {
                    return fetch(item.resolved_image).then(function (r) {
                        if (!r.ok) return;
                        return r.blob().then(function (b) {
                            return _blobToBase64(b).then(function (b64) {
                                fields.resolved_image_b64  = b64;
                                fields.resolved_image_name = item.resolved_image.split('/').pop();
                            });
                        });
                    }).catch(function () {});
                });
            }
            return p.then(function () { return _saveNcState(detailId, userInspectionId, fields); });
        });
    }

    /**
     * Pré-cache une liste d'items NC dans IndexedDB pour usage offline.
     * Les items proviennent de la réponse de pwaInspectionUrls (clé nc_items).
     * Traitement séquentiel pour ne pas saturer le réseau avec les fetches d'images.
     */
    function preCacheNcItems(items) {
        if (!items || !items.length) return;
        items.reduce(function (chain, item) {
            return chain.then(function () { return _cacheNcItem(item); });
        }, Promise.resolve());
    }

    global.PwaOffline = {
        openDB:           openDB,
        dispatchSync:     dispatchSync,
        preCacheNcItems:  preCacheNcItems,
    };

})(window);