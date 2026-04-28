<!-- Bouton d'aide -->
<style>
    .custom-help-btn {
        position: fixed;
        bottom: 20px;
        left: 20px;
        z-index: 1001;
    }
</style>

<a id="guide-trigger" 
   class="btn btn-primary p-3 rounded-circle d-flex align-items-center justify-content-center custom-help-btn" 
   href="{{ route('guide.index', $locale) }}" 
   data-bs-toggle-tooltip="{{ __('other.guides') }}">
    <i class="icon ti ti-help fs-7"></i>
</a>

<!-- Barre légale (anciennement footer) -->
<div id="legal-bar" class="legal-bar" aria-hidden="true">
    <div class="legal-bar-inner clearfix mb-0 text-muted text-bg-secondary">
        <div class="float">
            <p align="center" style="color:white;margin-top: 20px;">
                © Global Formation Inc. {{ date('Y') }} - 
                <a href="https://apps.paelo.ca/public/Politique_de_confidentialite_et_de_protection_des_renseignements_personnels.pdf" 
                   target="_blank" class="no-style">
                    {{ __('layouts.click_here_to_view_our_privacy_and_confidentiality_policy') }}
                </a>
            </p>
        </div>
    </div>
</div>

<style>
    /* Barre légale : état masqué par défaut */
    .legal-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        
        /* Masquage complet */
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        user-select: none;
        transition: opacity 0.25s ease, visibility 0.25s ease;
        will-change: opacity;
    }

    /* Barre légale : état visible */
    .legal-bar.is-shown {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        user-select: auto;
    }

    /* Liens */
    a.no-style {
        color: inherit;
        text-decoration: none;
    }
    a.no-style:hover {
        color: #000;
    }

    /* Optionnel : effet sur le bouton quand la barre est active */
    #guide-trigger.is-linked {
        box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
        transition: box-shadow 0.2s ease;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trigger = document.getElementById('guide-trigger');
        const legalBar = document.getElementById('legal-bar');
        let hideTimer = null;

        function showBar() {
            clearTimeout(hideTimer);
            legalBar.classList.add('is-shown');
            legalBar.setAttribute('aria-hidden', 'false');
            trigger?.classList.add('is-linked');
        }

        function hideBar() {
            legalBar.classList.remove('is-shown');
            legalBar.setAttribute('aria-hidden', 'true');
            trigger?.classList.remove('is-linked');
        }

        // Survol du bouton → afficher la barre
        trigger.addEventListener('mouseenter', showBar);
        trigger.addEventListener('mouseleave', () => {
            hideTimer = setTimeout(() => {
                if (!legalBar.matches(':hover')) {
                    hideBar();
                }
            }, 100);
        });

        // Survol de la barre → la garder visible
        legalBar.addEventListener('mouseenter', showBar);
        legalBar.addEventListener('mouseleave', hideBar);

        // Clic en dehors → cacher (utile mobile/tactile)
        document.addEventListener('click', (e) => {
            if (!trigger.contains(e.target) && !legalBar.contains(e.target)) {
                hideBar();
            }
        });
    });
</script>