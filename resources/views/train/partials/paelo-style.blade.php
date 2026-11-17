{{-- Styles "maquette PAELO" pour la vue de suivi de formation (train/view).
     Scopé à .paelo-tv. Les couleurs dérivent du thème actif via --bs-primary. --}}
<style>
.paelo-tv{
    /* Couleurs issues de la charte graphique de la compagnie (settings thème) */
    --tv-primary: var(--bs-primary, #0797e5);
    --tv-primary-rgb: var(--bs-primary-rgb, 7,151,229);
    --tv-secondary: var(--bs-secondary, #ff846d);
    --tv-secondary-rgb: var(--bs-secondary-rgb, 255,132,109);
    /* Surfaces & textes : dérivés du thème Bootstrap -> s'adaptent light/dark automatiquement */
    --tv-surface: var(--bs-card-bg, #fff);
    --tv-surface-2: var(--bs-tertiary-bg, #f7f9fa);
    --tv-ink: var(--bs-emphasis-color, #20252c);
    --tv-text: var(--bs-body-color, #3f4556);
    --tv-muted: var(--bs-secondary-color, #5f6a78);
    --tv-line: var(--bs-border-color, #e4ebef);
    /* Les couleurs d'état restent fixes pour conserver leur signification */
    --tv-green:#08b84b; --tv-yellow:#ffb238; --tv-red:#f65a5f;
    /* Fonds des badges d'état (clairs en light, remplacés en dark plus bas) */
    --tv-done-bg:#e5f8ec; --tv-done-fg:#087c38;
    --tv-current-bg:#fff0d1; --tv-current-fg:#6a4300;
    --tv-todo-bg:#fde3e4; --tv-todo-fg:#ad2830;
    --tv-shadow:0 10px 30px rgba(39,72,88,.10);
    color:var(--tv-text);
}
.paelo-tv *{box-sizing:border-box}

/* ===== Overrides MODE SOMBRE ===== */
[data-bs-theme="dark"] .paelo-tv{
    --tv-surface: var(--bs-card-bg, #2a3447);
    --tv-surface-2: var(--bs-tertiary-bg, #222b3a);
    --tv-ink: var(--bs-emphasis-color, #e9edf2);
    --tv-text: var(--bs-body-color, #c7cfda);
    --tv-muted: var(--bs-secondary-color, #9aa6b6);
    --tv-line: var(--bs-border-color, #3a4455);
    --tv-shadow:0 10px 30px rgba(0,0,0,.35);
    /* Badges d'état : fonds translucides lisibles sur fond sombre */
    --tv-done-bg: rgba(8,184,75,.18);   --tv-done-fg:#4ade80;
    --tv-current-bg: rgba(255,178,56,.20); --tv-current-fg:#ffcf6b;
    --tv-todo-bg: rgba(246,90,95,.20);  --tv-todo-fg:#ff8a8f;
}

/* Intro : titre + bouton retour */
.paelo-tv .tv-intro{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px;flex-wrap:wrap}
.paelo-tv .tv-intro h1{margin:0;max-width:620px;color:var(--tv-ink);font-size:clamp(19px,2.4vw,25px);line-height:1.2;font-weight:800;overflow-wrap:anywhere}
.paelo-tv .tv-intro .tv-subtitle{margin-top:4px;color:var(--tv-muted);font-size:14px}
.paelo-tv .tv-eyebrow{margin:0 0 4px;color:var(--tv-primary);font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase}
.paelo-tv .tv-back{min-height:46px;padding:0 16px;border:0;border-radius:13px;color:#fff;background:var(--tv-primary);font-weight:800;font-size:14px;display:inline-flex;align-items:center;gap:8px;white-space:nowrap;box-shadow:0 6px 16px rgba(var(--tv-primary-rgb),.24);text-decoration:none}
.paelo-tv .tv-back:hover{color:#fff;filter:brightness(.97)}

/* Carte d'action : bouton principal pleine largeur */
.paelo-tv .tv-action-card{padding:14px;margin-bottom:17px;border:1px solid var(--tv-line);border-radius:18px;background:var(--tv-surface);box-shadow:var(--tv-shadow)}
.paelo-tv .tv-primary-action{width:100%;min-height:54px;padding:0 18px;border:0;border-radius:15px;color:#fff;font-weight:900;font-size:16px;display:flex;align-items:center;justify-content:center;gap:10px;cursor:pointer;text-decoration:none;box-shadow:0 9px 22px rgba(0,151,229,.22)}
.paelo-tv .tv-primary-action.in-progress{color:#654000;background:linear-gradient(100deg,#f3a51d,var(--tv-yellow));box-shadow:0 9px 22px rgba(255,178,56,.28)}
.paelo-tv .tv-primary-action.not-started{color:#fff;background:linear-gradient(100deg,#e7484f,var(--tv-red));box-shadow:0 9px 22px rgba(246,90,95,.28)}
.paelo-tv .tv-primary-action.complete{color:#fff;background:linear-gradient(100deg,#079943,#14b85a);box-shadow:none;cursor:default}
.paelo-tv .tv-primary-action:hover{filter:brightness(.98);color:inherit}
.paelo-tv .tv-completion{margin-top:11px;padding-top:11px;border-top:1px solid var(--tv-line)}
.paelo-tv .tv-completion-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.paelo-tv .tv-completion-btn{min-height:52px;padding:0 14px;border:0;border-radius:13px;color:#fff;font-size:15px;font-weight:850;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;box-shadow:0 7px 17px rgba(39,72,88,.14);cursor:pointer}
.paelo-tv .tv-completion-btn.signature{background:var(--tv-secondary)}
.paelo-tv .tv-completion-btn.certificate{background:var(--tv-primary)}
.paelo-tv .tv-completion-btn:hover{color:#fff;filter:brightness(.97)}

/* Strip de ressources : Documents | Ajouter | temps */
.paelo-tv .tv-resource-strip{margin-bottom:20px;display:grid;grid-template-columns:minmax(108px,.9fr) minmax(96px,.8fr) minmax(132px,1.15fr);gap:9px}
.paelo-tv .tv-resource-btn{position:relative;width:100%;min-height:64px;padding:9px 11px;border:1px solid rgba(var(--tv-primary-rgb),.30);border-radius:16px;background:rgba(var(--tv-primary-rgb),.08);color:var(--tv-primary);display:flex;align-items:center;gap:10px;text-align:left;cursor:pointer;box-shadow:0 5px 16px rgba(30,101,133,.10);text-decoration:none}
.paelo-tv .tv-resource-btn.upload{color:var(--tv-secondary);border-color:rgba(var(--tv-secondary-rgb),.34);background:rgba(var(--tv-secondary-rgb),.10)}
.paelo-tv .tv-tool-icon{flex:0 0 auto;width:42px;height:42px;border-radius:12px;color:#fff;background:var(--tv-primary);font-size:20px;display:grid;place-items:center;position:relative}
.paelo-tv .tv-resource-btn.upload .tv-tool-icon{background:var(--tv-secondary)}
.paelo-tv .tv-tool-icon .tv-badge{position:absolute;right:-6px;top:-7px;min-width:19px;height:19px;padding:0 4px;border:2px solid #fff;border-radius:10px;background:#ff846d;color:#fff;font-size:10px;line-height:15px;display:grid;place-items:center}
.paelo-tv .tv-tool-copy strong{display:block;color:var(--tv-ink);font-size:14px}
.paelo-tv .tv-tool-copy small{display:block;margin-top:2px;color:var(--tv-muted);font-size:11px;font-weight:600}
.paelo-tv .tv-quick-times{min-width:0;padding:8px 10px;border:1px solid var(--tv-line);border-radius:16px;background:var(--tv-surface);display:grid;grid-template-columns:1fr 1fr;align-items:center;gap:8px;box-shadow:0 5px 16px rgba(39,72,88,.07)}
.paelo-tv .tv-quick-time{min-width:0}
.paelo-tv .tv-quick-time+.tv-quick-time{padding-left:8px;border-left:1px solid var(--tv-line)}
.paelo-tv .tv-quick-time span{display:block;color:var(--tv-muted);font-size:10px;font-weight:700}
.paelo-tv .tv-quick-time strong{display:block;margin-top:3px;color:var(--tv-ink);font-size:14px}
.paelo-tv .tv-quick-time.taken strong{color:var(--tv-green)}

/* Titres de section */
.paelo-tv .tv-section-title{margin:2px 2px 12px;display:flex;align-items:center;gap:10px}
.paelo-tv .tv-section-title h2{margin:0;color:var(--tv-ink);font-size:19px;font-weight:800}
.paelo-tv .tv-section-title.exam{margin-top:24px}

/* Modules (accordéon) */
.paelo-tv .tv-module{margin-bottom:12px;border:1px solid var(--tv-line);border-radius:16px;background:var(--tv-surface);box-shadow:0 4px 16px rgba(39,72,88,.055);overflow:hidden}
.paelo-tv .tv-module.current{border-color:var(--tv-yellow);box-shadow:0 8px 24px rgba(255,178,56,.16)}
.paelo-tv .tv-module-toggle{width:100%;min-height:76px;padding:12px 14px;border:0;background:transparent;text-align:left;display:grid;grid-template-columns:42px minmax(0,1fr) auto;align-items:center;gap:11px;cursor:pointer}
.paelo-tv .tv-module.current .tv-module-toggle{background:rgba(var(--tv-primary-rgb),.04)}
[data-bs-theme="dark"] .paelo-tv .tv-module.current .tv-module-toggle{background:rgba(255,178,56,.08)}
.paelo-tv .tv-module-number{width:42px;height:42px;border-radius:13px;color:#fff;background:var(--tv-red);font-weight:900;font-size:16px;display:grid;place-items:center}
.paelo-tv .tv-module.done .tv-module-number{color:var(--tv-done-fg);background:var(--tv-done-bg);border:2px solid var(--tv-green);box-shadow:0 0 0 3px rgba(8,184,75,.12)}
.paelo-tv .tv-badge{background:var(--tv-secondary) !important}
.paelo-tv .tv-module.current .tv-module-number{color:#5a3a00;background:var(--tv-yellow)}
.paelo-tv .tv-module-name{min-width:0}
.paelo-tv .tv-module-name strong{display:block;color:var(--tv-ink);font-size:15px;font-weight:900;line-height:1.35;text-transform:uppercase;overflow-wrap:anywhere}
.paelo-tv .tv-module-meta{display:block;margin-top:3px;font-size:12px;font-weight:700}
.paelo-tv .tv-module-meta.done{color:var(--tv-done-fg)}
.paelo-tv .tv-module-meta.failed{color:var(--tv-todo-fg)}
.paelo-tv .tv-module-state{display:flex;align-items:center;gap:8px}
.paelo-tv .tv-status{padding:5px 9px;border-radius:99px;font-size:12px;font-weight:800;white-space:nowrap;color:var(--tv-todo-fg);background:var(--tv-todo-bg)}
.paelo-tv .tv-status.done{color:var(--tv-done-fg);background:var(--tv-done-bg)}
.paelo-tv .tv-status.current{color:var(--tv-current-fg);background:var(--tv-current-bg)}
.paelo-tv .tv-chevron{color:var(--tv-muted);font-size:17px;transition:transform .2s}
.paelo-tv .tv-module.open .tv-chevron{transform:rotate(180deg)}
.paelo-tv .tv-task-list{display:none;border-top:1px solid var(--tv-line)}
.paelo-tv .tv-module.open .tv-task-list{display:block}

/* Tâches */
.paelo-tv .tv-task{padding:16px 14px;background:transparent;border-bottom:1px solid var(--tv-line);display:grid;grid-template-columns:minmax(0,1fr) auto;gap:12px;align-items:center}
.paelo-tv .tv-task:last-child{border-bottom:0}
.paelo-tv .tv-task-copy{min-width:0}
.paelo-tv .tv-task-kicker{display:flex;align-items:center;gap:7px;margin-bottom:3px;color:var(--tv-muted);font-size:12px;font-weight:700}
.paelo-tv .tv-state-icon{width:18px;height:18px;border-radius:50%;font-size:11px;display:grid;place-items:center;color:var(--tv-todo-fg);background:var(--tv-todo-bg)}
.paelo-tv .tv-state-icon.done{color:var(--tv-done-fg);background:var(--tv-done-bg)}
.paelo-tv .tv-state-icon.current{color:#5a3a00;background:var(--tv-yellow)}
.paelo-tv .tv-task h3{margin:0;color:var(--tv-ink);font-size:16px;font-weight:800;line-height:1.35;overflow-wrap:anywhere}
.paelo-tv .tv-task-meta{margin:4px 0 0;color:var(--tv-muted);font-size:13px}
.paelo-tv .tv-task-meta.done{color:var(--tv-green);font-weight:700}
.paelo-tv .tv-task-action{min-width:110px;min-height:44px;padding:0 14px;border:0;border-radius:12px;color:#fff;background:var(--tv-primary);font-size:13px;font-weight:800;display:inline-flex;align-items:center;justify-content:center;gap:6px;text-decoration:none;box-shadow:0 6px 14px rgba(var(--tv-primary-rgb),.22);cursor:pointer}
.paelo-tv .tv-task-action.done{color:var(--tv-done-fg);background:var(--tv-done-bg);box-shadow:none}
/* Bouton "Continuer" sur fond jaune plein : texte foncé fixe pour rester lisible
   en mode clair ET sombre (--tv-current-fg vire au jaune clair en dark et devenait
   quasi invisible sur le jaune vif). */
.paelo-tv .tv-task-action.current{color:#5a3a00;background:var(--tv-yellow);box-shadow:0 6px 14px rgba(255,178,56,.25)}
.paelo-tv .tv-task-action.start{color:#fff;background:var(--tv-red);box-shadow:0 6px 14px rgba(246,90,95,.24)}

/* Documents / graphique sections conservent les cards Bootstrap existantes */
.paelo-tv .card{border:1px solid var(--tv-line);border-radius:16px;background:var(--tv-surface);box-shadow:var(--tv-shadow)}

/* Signature pad responsive */
.paelo-signature-pad{display:block;width:100%;max-width:600px;height:auto;aspect-ratio:600/250;margin-inline:auto;border:1px solid var(--tv-line);border-radius:12px;background:#fff;touch-action:none}

/* Documents : bouton de téléchargement (couleur thème) */
.paelo-tv .paelo-doc-dl{display:inline-flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:12px;color:#fff;background:var(--tv-primary);box-shadow:0 6px 14px rgba(var(--tv-primary-rgb),.30);text-decoration:none}
.paelo-tv .paelo-doc-dl:hover{color:#fff;filter:brightness(.97)}
.paelo-tv .paelo-doc-table td{vertical-align:middle;color:var(--tv-text)}
.paelo-tv .paelo-doc-table td h5{margin:0;font-size:.98rem;font-weight:700;color:var(--tv-ink)}
.paelo-tv .paelo-doc-table a{color:var(--tv-ink)}

/* Zone d'upload (dropzone-like) theme-aware */
.paelo-tv .paelo-upload{margin-top:12px;padding:14px;border:1px dashed rgba(var(--tv-primary-rgb),.45);border-radius:14px;background:rgba(var(--tv-primary-rgb),.05)}
.paelo-tv .paelo-upload .paelo-upload-hint{display:block;margin-bottom:8px;font-size:.82rem;color:var(--tv-muted)}

/* Responsive */
@media(max-width:700px){
    .paelo-tv .tv-resource-strip{grid-template-columns:1fr 1fr}
    .paelo-tv .tv-quick-times{grid-column:1/-1}
}
@media(max-width:430px){
    .paelo-tv .tv-module-toggle{grid-template-columns:42px minmax(0,1fr)}
    .paelo-tv .tv-module-state{grid-column:2;justify-content:space-between;margin-top:2px}
    .paelo-tv .tv-task{grid-template-columns:1fr}
    .paelo-tv .tv-task-action{width:100%}
    .paelo-tv .tv-tool-copy small{display:none}
}
</style>
<style>
/* ===== Lecture de procédure (maquettes PAELO-procedure-*) ===== */
.paelo-tv .tv-proc-card{border:1px solid var(--tv-line);border-radius:18px;background:var(--tv-surface);box-shadow:var(--tv-shadow);overflow:hidden;margin-bottom:16px}
.paelo-tv .tv-proc-head{padding:16px 18px;border-bottom:1px solid var(--tv-line);background:rgba(var(--tv-primary-rgb),.06)}
.paelo-tv .tv-proc-head h2{margin:0;font-size:17px;font-weight:800;color:var(--tv-ink)}
.paelo-tv .tv-proc-row{display:grid;grid-template-columns:48px minmax(0,1fr) auto;align-items:center;gap:14px;padding:16px 18px;border-bottom:1px solid var(--tv-line)}
.paelo-tv .tv-proc-row:last-child{border-bottom:0}
.paelo-tv .tv-proc-icon{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;font-size:20px;font-weight:900;color:var(--tv-todo-fg);background:var(--tv-todo-bg)}
.paelo-tv .tv-proc-row.read .tv-proc-icon{color:var(--tv-done-fg);background:var(--tv-done-bg);border:2px solid var(--tv-green);box-shadow:0 0 0 3px rgba(8,184,75,.12)}
.paelo-tv .tv-proc-copy{min-width:0}
.paelo-tv .tv-proc-copy h3{margin:0 0 6px;font-size:16px;font-weight:800;color:var(--tv-ink);overflow-wrap:anywhere}
.paelo-tv .tv-proc-details{display:flex;flex-wrap:wrap;align-items:center;gap:8px;font-size:12px;color:var(--tv-muted)}
.paelo-tv .tv-proc-status{padding:4px 10px;border-radius:99px;font-weight:800;color:var(--tv-todo-fg);background:var(--tv-todo-bg)}
.paelo-tv .tv-proc-status.read{color:var(--tv-done-fg);background:var(--tv-done-bg)}
.paelo-tv .tv-proc-version{font-weight:700}
/* Bouton "Lire" (à lire) : rouge fixe, comme la couleur de statut (indépendant du thème) */
.paelo-tv .tv-proc-action{min-width:120px;min-height:46px;padding:0 16px;border:0;border-radius:12px;color:#fff;background:var(--tv-red);font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center;gap:6px;text-decoration:none;box-shadow:0 6px 14px rgba(246,90,95,.24);cursor:pointer}
/* Bouton "Consulter" (lue) : vert fixe (adapté dark) */
.paelo-tv .tv-proc-action.read{color:var(--tv-done-fg);background:var(--tv-done-bg);box-shadow:none}
.paelo-tv .tv-proc-history-toggle{width:100%;padding:12px 18px;border:0;background:transparent;display:flex;align-items:center;justify-content:space-between;font-weight:700;color:var(--tv-text);cursor:pointer}
.paelo-tv .tv-proc-history{border-top:1px solid var(--tv-line)}
/* État vide : texte horizontal et lisible (pas dans la grille de la ligne) */
.paelo-tv .tv-proc-empty{padding:20px 18px;text-align:center;color:var(--tv-muted);font-size:14px;font-weight:600;white-space:normal;word-break:normal}
@media(max-width:480px){
    .paelo-tv .tv-proc-row{grid-template-columns:40px minmax(0,1fr);}
    .paelo-tv .tv-proc-action{grid-column:1/-1;width:100%;margin-top:4px}
}
</style>
