import { initFormHandler             } from './form-handler.js';
import { initSyncListener, autoResumeSync } from './sync-listener.js';
import { saveCsrfToken                } from './db.js';

async function init() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfMeta && csrfMeta.content) {
        // Attendre que le token soit bien persisté avant de tenter une sync
        await saveCsrfToken(csrfMeta.content);
    }

    initFormHandler();
    initSyncListener();

    // Relance automatique au chargement si des items sont en attente
    if (navigator.onLine) {
        await autoResumeSync();
    }
}

init();
