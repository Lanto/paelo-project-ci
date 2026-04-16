import { getPendingCount, getPendingInspections, getCsrfToken, updateSyncStatus } from './db.js';

// ── Helpers UI ─────────────────────────────────────────────────────────────

async function updatePendingCounter() {
    const count = await getPendingCount();
    const el    = document.getElementById('pending-count');
    if (!el) return;
    if (count > 0) {
        const i18n = window.__PWA_I18N || {};
        el.textContent = count === 1
            ? (i18n.pending_one  || '1 fiche en attente')
            : count + ' ' + (i18n.pending_many || 'fiches en attente');
        el.removeAttribute('hidden');
    } else {
        el.setAttribute('hidden', '');
    }
}

function updateConnectionStatus(online) {
    const el = document.getElementById('connection-status');
    if (!el) return;
    const i18n         = window.__PWA_I18N || {};
    el.dataset.online  = online ? '1' : '0';
    el.style.background = online ? '#28a745' : '#ffc107';
    el.title            = online ? (i18n.online || 'Connecté') : (i18n.offline || 'Hors ligne');
}

/**
 * Affiche un message dans #sync-status.
 * @param {string} message  Texte à afficher
 * @param {'info'|'success'|'warning'|'danger'} type  Couleur Bootstrap
 * @param {number|null} autoHideMs  Masquer après N ms (null = permanent)
 */
function showSyncStatus(message, type, autoHideMs = null) {
    const el = document.getElementById('sync-status');
    if (!el) return;

    const classMap = {
        info:    'badge bg-info text-white',
        success: 'badge bg-success',
        warning: 'badge bg-warning text-dark',
        danger:  'badge bg-danger',
    };

    el.textContent = message;
    el.className   = classMap[type] || classMap.info;
    el.removeAttribute('hidden');

    if (autoHideMs) {
        clearTimeout(el._autoHideTimer);
        el._autoHideTimer = setTimeout(() => el.setAttribute('hidden', ''), autoHideMs);
    }
}

function hideSyncStatus() {
    const el = document.getElementById('sync-status');
    if (el) el.setAttribute('hidden', '');
}

// ── Gestion du message SYNC_COMPLETE ────────────────────────────────────────

/**
 * Traite les résultats d'une sync d'en-tête d'inspection (tableau de {uuid, status}).
 */
async function handleInspectionSyncResults(results) {
    const i18n = window.__PWA_I18N || {};
    let synced = 0, conflicts = 0;

    for (const result of results) {
        if (!result || !result.id) continue;

        if (result.status === 'synced') {
            await updateSyncStatus(result.id, 'synced');
            synced++;
        } else if (result.status === 'conflict') {
            await updateSyncStatus(result.id, 'conflict', result.server);
            conflicts++;
        }
    }

    // Afficher le résultat global dans #sync-status
    if (synced > 0 && conflicts === 0) {
        const msg = (i18n.sync_done || ':count élément(s) synchronisé(s)')
            .replace(':count', synced);
        showSyncStatus('✓ ' + msg, 'success', 6000);
    } else if (conflicts > 0 && synced === 0) {
        const msg = (i18n.sync_conflict_count || ':count conflit(s) détecté(s)')
            .replace(':count', conflicts);
        showSyncStatus('⚠ ' + msg, 'warning');
    } else if (synced > 0 && conflicts > 0) {
        const msgS = (i18n.sync_done || ':count synchronisé(s)').replace(':count', synced);
        const msgC = (i18n.sync_conflict_count || ':count conflit(s)').replace(':count', conflicts);
        showSyncStatus('⚠ ' + msgS + ' — ' + msgC, 'warning', 8000);
    }
}

/**
 * Traite les résultats d'une sync queue (conform / nc / complete).
 * results = { success: N, failed: M }
 */
function handleQueueSyncResults(queue, results) {
    const i18n    = window.__PWA_I18N || {};
    const success = results.success || 0;
    const failed  = results.failed  || 0;

    if (failed > 0 && success === 0) {
        const msg = (i18n.sync_partial || 'Sync partielle — :failed échoué(s)')
            .replace(':failed', failed);
        showSyncStatus('⚠ ' + msg, 'warning', 8000);
        return;
    }

    if (success === 0) return; // rien à afficher

    let label;
    if (queue === 'conform')  label = i18n.sync_conform_done  || 'Statuts synchronisés';
    else if (queue === 'nc')  label = i18n.sync_nc_done       || 'Non-conformités synchronisées';
    else                      label = i18n.sync_complete_done  || 'Complétion synchronisée';

    const suffix = failed > 0
        ? ' (' + (i18n.sync_partial || ':failed échoué(s)').replace(':failed', failed) + ')'
        : '';

    showSyncStatus('✓ ' + label + suffix, failed > 0 ? 'warning' : 'success', 6000);
}

// ── autoResumeSync ──────────────────────────────────────────────────────────

/**
 * Tente une sync immédiate de tous les items "pending" en IndexedDB.
 * Appelé au chargement de page ET à chaque retour de connexion.
 * Repli sur Background Sync si l'appel échoue.
 */
async function attemptBatchSync(pending) {
    const csrf = await getCsrfToken();
    if (!csrf) return { ok: false, reason: 'no-csrf' };

    let response;
    try {
        response = await fetch('/api/inspections/sync', {
            method:      'POST',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept':       'application/json',
            },
            body: JSON.stringify({ inspections: pending }),
        });
    } catch {
        return { ok: false, reason: 'network' };
    }

    if (!response.ok) return { ok: false, reason: 'http-' + response.status };

    const json = await response.json();
    return { ok: true, results: json.results || [] };
}

async function registerBgSync() {
    if (!('serviceWorker' in navigator) || !('SyncManager' in window)) return;
    try {
        const reg = await navigator.serviceWorker.ready;
        await reg.sync.register('sync-inspections');
    } catch {}
}

export async function autoResumeSync() {
    const all    = await getPendingInspections();
    const toSync = all.filter(r => r.sync_status === 'pending');
    if (!toSync.length) return;

    const i18n = window.__PWA_I18N || {};
    showSyncStatus(i18n.sync_in_progress || 'Synchronisation en cours…', 'info');

    const result = await attemptBatchSync(toSync);

    if (!result.ok) {
        // Repli sur Background Sync pour une relance automatique plus tard
        await registerBgSync();
        hideSyncStatus();
        return;
    }

    await handleInspectionSyncResults(result.results);
    await updatePendingCounter();
}

// ── Export principal ────────────────────────────────────────────────────────

export function initSyncListener() {
    if (!('serviceWorker' in navigator)) return;

    // Écoute les messages du Service Worker
    navigator.serviceWorker.addEventListener('message', async function (event) {
        const data  = event.data || {};
        if (data.type !== 'SYNC_COMPLETE') return;

        const results = data.results;
        const queue   = data.queue;

        if (Array.isArray(results)) {
            // Sync d'en-tête d'inspection (tableau {uuid, status})
            await handleInspectionSyncResults(results);
        } else if (queue && results && typeof results === 'object') {
            // Sync queue (conform / nc / complete)
            handleQueueSyncResults(queue, results);
        }

        await updatePendingCounter();
    });

    // Connexion rétablie : si des éléments sont en attente, indiquer la sync
    window.addEventListener('online', async function () {
        updateConnectionStatus(true);
        const count = await getPendingCount();
        if (count > 0) {
            const i18n = window.__PWA_I18N || {};
            showSyncStatus(i18n.sync_in_progress || 'Synchronisation en cours…', 'info');
            autoResumeSync();
        }
    });

    window.addEventListener('offline', function () {
        updateConnectionStatus(false);
        hideSyncStatus();
    });

    updateConnectionStatus(navigator.onLine);
    updatePendingCounter();
}
