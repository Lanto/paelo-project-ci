import { saveInspection, updateSyncStatus, getCsrfToken } from './db.js';

function getOrCreateDeviceId() {
    let deviceId = localStorage.getItem('inspection_device_id');
    if (!deviceId) {
        deviceId = crypto.randomUUID();
        localStorage.setItem('inspection_device_id', deviceId);
    }
    return deviceId;
}

function setSyncStatus(message, type) {
    const el = document.getElementById('sync-status');
    if (!el) return;
    el.textContent = message;
    el.className   = 'badge bg-' + (
        type === 'success' ? 'success' :
        type === 'warning' ? 'warning text-dark' :
        type === 'danger'  ? 'danger' : 'info text-white'
    );
    el.removeAttribute('hidden');
}

function showConflictBanner(serverData) {
    const banner = document.getElementById('conflict-banner');
    if (!banner) return;
    banner.classList.remove('d-none');
    banner.classList.add('d-flex');
    const info = banner.querySelector('[data-conflict-info]');
    if (info && serverData && serverData.updated_at) {
        info.textContent = serverData.updated_at;
    }
}

async function attemptImmediateSync(data) {
    const csrf = await getCsrfToken();
    if (!csrf) return false;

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
            body: JSON.stringify({ inspections: [data] }),
        });
    } catch {
        return false;
    }

    if (!response.ok) return false;

    const json   = await response.json();
    const result = json.results && json.results[0];
    if (!result) return false;

    if (result.status === 'synced') {
        await updateSyncStatus(data.id, 'synced');
        return true;
    }
    if (result.status === 'conflict') {
        await updateSyncStatus(data.id, 'conflict', result.server);
        showConflictBanner(result.server);
        return true;
    }

    return false;
}

async function registerBackgroundSync() {
    if ('serviceWorker' in navigator && 'SyncManager' in window) {
        const reg = await navigator.serviceWorker.ready;
        await reg.sync.register('sync-inspections');
    } else {
        window.addEventListener('online', async function retry() {
            window.removeEventListener('online', retry);
            const data = window.__PENDING_INSPECTION_SYNC;
            if (data) {
                const ok = await attemptImmediateSync(data);
                if (ok) setSyncStatus((window.__PWA_I18N && window.__PWA_I18N.synced) || 'Synchronisé', 'success');
            }
        }, { once: true });
    }
}

export function initFormHandler() {
    const form = document.getElementById('inspection-form');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const formData = new FormData(form);
        const payload  = {};
        for (const [key, value] of formData.entries()) {
            if (key === '_token' || key === '_method') continue;
            payload[key] = value;
        }

        const id = parseInt(
            (form.querySelector('[name="inspection_id"]') || {}).value
            || window.__INSPECTION_ID
            || '0'
        );

        if (!id) {
            console.warn('[PWA] inspection_id manquant — abandon de la sauvegarde offline');
            return;
        }

        const data = {
            id:             id,
            client_version: new Date().toISOString(),
            device_id:      getOrCreateDeviceId(),
            payload:        payload,
        };

        window.__PENDING_INSPECTION_SYNC = data;

        await saveInspection(data);
        setSyncStatus((window.__PWA_I18N && window.__PWA_I18N.saved_offline) || 'Sauvegardé localement', 'info');

        if (navigator.onLine) {
            try {
                const ok = await attemptImmediateSync(data);
                if (ok) {
                    setSyncStatus((window.__PWA_I18N && window.__PWA_I18N.synced) || 'Synchronisé', 'success');
                    return;
                }
            } catch {}
        }

        await registerBackgroundSync();
        setSyncStatus((window.__PWA_I18N && window.__PWA_I18N.pending) || 'En attente de synchronisation', 'warning');
    });
}
