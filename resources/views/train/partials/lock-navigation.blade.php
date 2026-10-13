{{--
    Restriction de navigation — UNIQUEMENT pour les pages track-record
    (review de module/examen et vue de fin de formation).

    Objectif :
      - Empêcher l'actualisation (F5 / Ctrl+R / Cmd+R / bouton recharger).
      - Empêcher le retour arrière du navigateur (bouton Précédent) :
        toute tentative re-redirige sur CETTE MÊME page.
      - Le seul moyen de quitter est le bouton « Revenir à mes formations »
        (classe .btn-allow-leave).

    Ainsi, un rechargement ne peut pas ré-attribuer une attestation
    (étoiles multiples), car la page ne se recharge jamais via F5/back.
--}}
<script type="text/javascript">
(function () {
    // Drapeau : passe à true uniquement quand on quitte via le bouton autorisé.
    var allowLeave = false;

    // 1) Autoriser la sortie via le bouton « Revenir à mes formations »
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-allow-leave').forEach(function (el) {
            el.addEventListener('click', function () {
                allowLeave = true;
            });
        });
    });

    // 2) Bloquer F5 / Ctrl+R / Cmd+R
    document.addEventListener('keydown', function (e) {
        var key = (e.key || '').toLowerCase();
        var isReload =
            key === 'f5' ||
            ((e.ctrlKey || e.metaKey) && key === 'r');
        if (isReload) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }, true);

    // 3) Bloquer le rechargement / fermeture non autorisés (F5 via menu, etc.)
    window.addEventListener('beforeunload', function (e) {
        if (allowLeave) {
            return undefined; // sortie autorisée, pas de blocage
        }
        e.preventDefault();
        e.returnValue = ''; // nécessaire pour déclencher la confirmation navigateur
        return '';
    });

    // 4) Bloquer le bouton Précédent du navigateur :
    //    on empile un état factice puis, à chaque "popstate", on ré-empile
    //    pour rester sur la page courante.
    history.pushState(null, document.title, window.location.href);
    window.addEventListener('popstate', function () {
        history.pushState(null, document.title, window.location.href);
    });
})();
</script>
