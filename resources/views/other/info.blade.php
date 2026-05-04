@extends('layouts.app-bo')
@section('title', __('users.info'))
@section('content')

<div class="main-content container-fluid py-5">
    <div class="site-about">
        @if(auth()->user()->role_user->role_id == 1)
        <!-- Time bank Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body text-center py-3">
                <a class="text-decoration-none d-inline-flex align-items-center"    href="{{ route('time-bank.index', $locale) }}" >
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                    <span class="text-primary fw-medium">{{ __('other.time_bank') }}</span>
                </a>
            </div>
        </div>
        @endif

        <!-- Guides Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body text-center py-3">
                <a class="text-decoration-none d-inline-flex align-items-center"    href="{{ route('guide.index', $locale) }}" >
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                    <span class="text-primary fw-medium">{{ __('other.guides') }}</span>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- About Section -->
            <div class="col-lg-5">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-container rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #4ddcbb, #2ab5a0);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="8" y1="6" x2="21" y2="6"></line>
                                    <line x1="8" y1="12" x2="21" y2="12"></line>
                                    <line x1="8" y1="18" x2="21" y2="18"></line>
                                    <line x1="3" y1="6" x2="3.01" y2="6"></line>
                                    <line x1="3" y1="12" x2="3.01" y2="12"></line>
                                    <line x1="3" y1="18" x2="3.01" y2="18"></line>
                                </svg>
                            </div>
                            <h1 class="h3 mb-0 text-dark fw-bold">{{ __('users.about') }}</h1>
                        </div>

                        <p class="text-muted mb-4">{{ __('users.about_txt1') }}<br>{{ __('users.about_txt2') }}</p>

                        <div class="bg-light rounded p-3">
                            <h5 class="mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                                <strong>{{ __('users.version') }}</strong>
                            </h5>
                            <p class="mb-0 text-muted">{{ __('users.pa_laravel') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Spacer Column -->
            <div class="col-lg-2"></div>

            <!-- Contact Section -->
            <div class="col-lg-5">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-container rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #4ddcbb, #2ab5a0);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <h1 class="h3 mb-0 text-dark fw-bold">Contact</h1>
                        </div>

                        <p class="text-muted mb-4">{{ __('users.about_txt3') }}</p>

                        <div class="bg-light rounded p-4">
                            <h5 class="mb-3 text-dark">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                                Support | PAELO Inc.
                            </h5>
                            
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 text-success">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                    <strong>Téléphone :</strong> 
                                    <a href="tel:1-819-378-4747" class="text-decoration-none">1-819-378-4747</a>
                                </li>
                                <li class="mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 text-success">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                    <strong>E-mail :</strong> 
                                    <a href="mailto:support@paelo.ca" class="text-decoration-none">support@paelo.ca</a>
                                </li>
                                <li class="mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2 text-success">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                    <strong>Site web :</strong> 
                                    <a href="https://www.paelo.ca" target="_blank" rel="noopener noreferrer" class="text-decoration-none">www.paelo.ca</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thank You Section -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <button class="btn thank-you-btn d-inline-flex align-items-center justify-content-center px-4 py-3" style="background: linear-gradient(135deg, #ffd700, #ffb700); border: none; border-radius: 50px; transition: all 0.3s ease;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                            <span class="fw-bold text-dark" style="font-size: 1.2rem;">{{ __('users.thanks') }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ms-2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </button>
                        <p class="mt-3 mb-0 text-muted" align="center">{{ __('users.motivation') }}<br>
                        © Global Formation Inc. {{ date('Y') }} - <a href="https://apps.paelo.ca/public/Politique_de_confidentialite_et_de_protection_des_renseignements_personnels.pdf" target="_blank" class="no-style">{{ __('layouts.click_here_to_view_our_privacy_and_confidentiality_policy') }}</a></p>
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
    </div>
</div>

<style>
.thank-you-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
    background: linear-gradient(135deg, #ffdf40, #ffc400) !important;
}

.thank-you-btn:active {
    transform: translateY(0);
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
}

.card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
}

.icon-container {
    transition: transform 0.3s ease;
}

.icon-container:hover {
    transform: scale(1.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const thankYouBtn = document.querySelector('.thank-you-btn');
    
    thankYouBtn.addEventListener('click', function() {
        // Animation au clic
        this.style.transform = 'scale(0.95)';
        this.style.boxShadow = '0 2px 10px rgba(255, 215, 0, 0.4)';
        
        setTimeout(() => {
            this.style.transform = '';
            this.style.boxShadow = '';
            
            // Effet de confettis (optionnel)
            createConfetti();
        }, 150);
    });
    
    function createConfetti() {
        const btnRect = thankYouBtn.getBoundingClientRect();
        const centerX = btnRect.left + btnRect.width / 2;
        const centerY = btnRect.top + btnRect.height / 2;
        
        for (let i = 0; i < 20; i++) {
            setTimeout(() => {
                const confetti = document.createElement('div');
                confetti.innerHTML = '✨';
                confetti.style.position = 'fixed';
                confetti.style.left = centerX + 'px';
                confetti.style.top = centerY + 'px';
                confetti.style.fontSize = '20px';
                confetti.style.pointerEvents = 'none';
                confetti.style.zIndex = '9999';
                confetti.style.animation = `confetti-fall ${Math.random() * 2 + 1}s linear forwards`;
                
                document.body.appendChild(confetti);
                
                setTimeout(() => {
                    confetti.remove();
                }, 2000);
            }, i * 50);
        }
    }
});

// CSS pour l'animation des confettis
const style = document.createElement('style');
style.textContent = `
@keyframes confetti-fall {
    0% {
        transform: translate(0, 0) rotate(0deg);
        opacity: 1;
    }
    100% {
        transform: translate(${Math.random() * 100 - 50}px, 100px) rotate(${Math.random() * 360}deg);
        opacity: 0;
    }
}
`;
document.head.appendChild(style);
</script>
@endsection