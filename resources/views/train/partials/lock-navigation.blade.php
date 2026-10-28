{{--
    Restriction de navigation — UNIQUEMENT pour les pages track-record
    (review de module/examen et vue de fin de formation).

    Objectif :
      - Empêcher l'actualisation clavier (F5 / Ctrl+R / Cmd+R).
      - Empêcher le retour arrière du navigateur (bouton Précédent) :
        toute tentative reste sur CETTE MÊME page.
      - Si la page est tout de même rechargée (bouton "recharger" du navigateur,
        non interceptable sans pop-up), on redirige automatiquement vers la page
        cible au lieu de ré-afficher la page de résultat — ce qui neutralise
        tout risque d'attestation multiple.

    IMPORTANT : aucune boîte de dialogue "Quitter le site ?" (pas de beforeunload).
--}}
@php
    // URL de redirection après un rechargement (fournie par la vue qui inclut ce partial).
    $lockRedirectUrl = $redirectUrl ?? url()->current();
@endphp
<script type="text/javascript">
(function () {
    var redirectUrl = @json($lockRedirectUrl);

    // 1) Détecter un rechargement de page (F5, bouton recharger, etc.).
    //    Si la page a été rechargée, on quitte immédiatement vers la page cible.
    try {
        var navType = null;
        var navEntries = (window.performance && performance.getEntriesByType)
            ? performance.getEntriesByType('navigation')
            : null;
        if (navEntries && navEntries.length) {
            navType = navEntries[0].type; // 'navigate' | 'reload' | 'back_forward'
        } else if (window.performance && performance.navigation) {
            // API dépréciée (fallback anciens navigateurs) : 1 = reload
            navType = performance.navigation.type === 1 ? 'reload' : 'navigate';
        }
        if (navType === 'reload' && redirectUrl) {
            window.location.replace(redirectUrl);
            return;
        }
    } catch (err) {
        // En cas d'indisponibilité de l'API, on ne bloque rien.
    }

    // 2) Bloquer F5 / Ctrl+R / Cmd+R au clavier.
    document.addEventListener('keydown', function (e) {
        var key = (e.key || '').toLowerCase();
        var isReload = key === 'f5' || ((e.ctrlKey || e.metaKey) && key === 'r');
        if (isReload) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }, true);

    // 3) Bloquer le bouton Précédent du navigateur : on empile un état factice
    //    puis, à chaque "popstate", on ré-empile pour rester sur la page courante.
    history.pushState(null, document.title, window.location.href);
    window.addEventListener('popstate', function () {
        history.pushState(null, document.title, window.location.href);
    });
})();
</script>
