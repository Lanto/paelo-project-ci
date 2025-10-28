<footer>
    <div class="footer clearfix mb-0 text-muted text-bg-secondary">
        <div class="float">
            <p align="center" style="color:white;margin-top: 20px;">© Global Formation Inc. {{ date('Y') }} - <a href="https://apps.paelo.ca/public/Politique_de_confidentialite_et_de_protection_des_renseignements_personnels.pdf" target="_blank" class="no-style">{{ __('layouts.click_here_to_view_our_privacy_and_confidentiality_policy') }}</a></p>
        </div>
    </div>
</footer>

<style>

    .footer {
        position: fixed;
        bottom: 0;
        width: 100%;
        z-index: 1000;
        flex: 1;
        transition: opacity 0.3s ease;
        opacity: 0;

    }
    a.no-style {
        color: inherit;      /* hérite de la couleur du texte parent */
        text-decoration: none; /* enlève le soulignement */
    }

    a.no-style:hover {
        color: #000; /* couleur au survol, ici noir */
    }
    

</style>
<script>
    window.addEventListener('scroll', () => {
  const footer = document.querySelector('.footer');
  const scrollBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight;
  footer.style.opacity = scrollBottom ? 1 : 0;
});

</script>