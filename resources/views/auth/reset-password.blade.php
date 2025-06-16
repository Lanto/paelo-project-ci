@extends('layouts.app-guest')
@section('title', __('auth.rester_password'))
@section('content')
<style>
    /* Styles pour garantir que l'icône reste bien positionnée */
    .form-control-icon {
        position: absolute;
        z-index: 2;
        left: 0;
        top: 25px; /* Position fixe par rapport au haut du conteneur */
        padding: 10px;
        width: 40px;
        text-align: center;
    }
    
    /* Ajuster la position du label pour qu'il ne chevauche pas l'icône */
    .form-group label {
        display: block;
        margin-bottom: 5px;
    }
    
    /* Ajouter de l'espace pour l'icône dans les inputs */
    .form-control, select.form-control {
        padding-left: 40px !important; /* S'assurer que le texte ne chevauche pas l'icône */
    }
    
    .position-relative {
        position: relative;
    }
    
    /* Style pour tous les messages d'erreur */
    .text-danger, .invalid-feedback {
        color: #dc3545 !important;
        font-size: 0.875rem;
        font-weight: bold;
        display: block;
        margin-top: 0.5rem;
    }
    
    /* S'assurer que le conteneur des champs prend en compte la hauteur du message d'erreur */
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    /* Ajustement de l'espacement pour les messages d'erreur */
    #password-match-error {
        margin-top: 0.5rem;
        clear: both;
        display: block;
    }
    
    /* Style spécifique pour les sélecteurs */
    select.form-control {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3E%3Cpath fill='%23333' d='M0 0l4 4 4-4z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 8px 8px;
    }
    
    /* Style supplémentaire pour les messages d'erreur de validation */
    .form-control.is-invalid {
        border-color: #dc3545 !important;
    }
    
    /* Style pour le message spécifique de réponse incorrecte */
    [data-validation-error="security_answer"] {
        color: #dc3545 !important;
        font-weight: bold;
    }

    /* Style pour l'icône show/hide password */
    .password-toggle {
        position: absolute;
        right: 10px;
        top: 35px;
        cursor: pointer;
        z-index: 3;
    }
</style>

<div class="card-body">
    <div class="text-center mb-5">
        <img src="{{url('assets/images/favicon.svg')}}" height="100" class='mb-4'>
        <h3>{{ __('auth.rester_password') }}</h3>
    </div>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.store', ['locale' => app()->getLocale()]) }}" id="reset-password-form">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Section 1: Security Questions -->
        <div class="section mb-4">
            <h4 class="mb-3">{{ __('Security Information') }}</h4>

            <!-- Security Question -->
            <div class="form-group position-relative has-icon-left mb-4">
                <div class="position-relative">
                    <div class="form-control-icon">
                        <i data-feather="help-circle"></i>
                    </div>
                    <?php 
                        $user = \App\Models\User::where('remember_token', $request->route('token'))->first();
                    ?>

                    <x-input-label for="security_question" :value="__('Security Question')" />
                    <select class="form-control" id="security_question" name="security_question" disabled>
                        @foreach(\App\Models\User::SECURITY_QUESTIONS as $key => $question)
                            <option value="{{ $key }}" {{ $user->security_question_id == $key ? 'selected' : '' }}>
                                {{ $question }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="security_question" value="{{ $user->security_question_id }}">
                    <x-input-error :messages="$errors->get('security_question')" class="mt-2" />
                </div>
            </div>

            <!-- Security Answer -->
            <div class="form-group position-relative has-icon-left mb-4">
                <div class="position-relative">
                    <div class="form-control-icon">
                        <i data-feather="check-circle"></i>
                    </div>
                    <x-input-label for="security_answer" :value="__('Security Answer')" />
                    <x-text-input id="security_answer" class="block mt-1 w-full form-control {{ $errors->has('security_answer') ? 'is-invalid' : '' }}" type="text" name="security_answer" required />
                </div>
                @if($errors->has('security_answer'))
                    <div class="text-danger" data-validation-error="security_answer">{{ $errors->first('security_answer') }}</div>
                @endif
            </div>
        </div>

        <!-- Section 2: Password Reset -->
        <div class="section">
            <h4 class="mb-3">{{ __('New Password') }}</h4>

            <!-- Password -->
            <div class="form-group position-relative has-icon-left mb-4">
                <div class="position-relative">
                    <div class="form-control-icon">
                        <i data-feather="lock"></i>
                    </div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" type="password" name="password" required autocomplete="new-password" minlength="8" onkeyup="checkPasswordValidation()" />
                    <i class="password-toggle" data-feather="eye" onclick="togglePassword('password')"></i>
                    <div id="password-requirements" class="form-text">
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Le mot de passe doit contenir au moins 8 caractères et au moins 1 chiffre.
                        </small>
                    </div>
                    <div id="password-length-error" class="invalid-feedback" style="display: none;">
                        <strong>Le mot de passe doit contenir au moins 8 caractères.</strong>
                    </div>
                    <div id="password-digit-error" class="invalid-feedback" style="display: none;">
                        <strong>Le mot de passe doit contenir au moins 1 chiffre.</strong>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group position-relative has-icon-left mb-4">
                <div class="position-relative">
                    <div class="form-control-icon">
                        <i data-feather="lock"></i>
                    </div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full form-control" type="password" name="password_confirmation" required autocomplete="new-password" onkeyup="checkPasswordMatch()" />
                    <i class="password-toggle" data-feather="eye" onclick="togglePassword('password_confirmation')"></i>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
                <div id="password-match-error" class="text-danger mt-2" style="display: none;">{{ __('Passwords do not match') }}</div>
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-4 btn btn-primary float-right" id="submit-btn">
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('ready');
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const errorMessage = document.getElementById('password-match-error');
        const submitBtn = document.getElementById('submit-btn');
        const form = document.getElementById('reset-password-form');
        
        let debounceTimer;
        let hasStartedTyping = false; // Variable pour suivre si l'utilisateur a commencé à taper
        
        // Fonction pour valider le mot de passe
        function validatePassword(password) {
            const errors = [];
            
            // Vérifier la longueur minimale
            if (password.length < 8) {
                errors.push('length');
            }
            
            // Vérifier la présence d'au moins 1 chiffre
            if (!/\d/.test(password)) {
                errors.push('digit');
            }
            
            return errors;
        }
        
        // Fonction pour vérifier la validation du mot de passe
        function checkPasswordValidation() {
            const password = passwordInput.value;
            const lengthError = document.getElementById('password-length-error');
            const digitError = document.getElementById('password-digit-error');
            
            // Masquer tous les messages d'erreur
            lengthError.style.display = 'none';
            digitError.style.display = 'none';
            passwordInput.classList.remove('is-invalid');
            
            // Valider le mot de passe seulement si l'utilisateur a commencé à taper
            if (hasStartedTyping) {
                const passwordErrors = validatePassword(password);
                
                // Afficher les erreurs de validation
                if (passwordErrors.includes('length')) {
                    lengthError.style.display = 'block';
                    passwordInput.classList.add('is-invalid');
                }
                
                if (passwordErrors.includes('digit')) {
                    digitError.style.display = 'block';
                    passwordInput.classList.add('is-invalid');
                }
            }
            
            // Vérifier la correspondance des mots de passe
            checkPasswordMatch();
        }
        
        // Fonction pour vérifier la correspondance des mots de passe
        function checkPasswordMatch() {
            if (passwordInput.value === '' || confirmInput.value === '') {
                errorMessage.style.display = 'none';
                // Désactiver le bouton si les champs sont vides
                submitBtn.disabled = true;
                return false;
            }
            
            // Vérifier d'abord la validation du mot de passe seulement si l'utilisateur a commencé à taper
            if (hasStartedTyping) {
                const passwordErrors = validatePassword(passwordInput.value);
                if (passwordErrors.length > 0) {
                    submitBtn.disabled = true;
                    return false;
                }
            }
            
            if (passwordInput.value !== confirmInput.value) {
                errorMessage.style.display = 'block';
                submitBtn.disabled = true;
                return false;
            } else {
                errorMessage.style.display = 'none';
                submitBtn.disabled = false;
                return true;
            }
        }
        
        // Désactiver le bouton par défaut jusqu'à ce que les mots de passe correspondent
        submitBtn.disabled = true;
        
        // Fonction debounce pour attendre que l'utilisateur ait fini de taper
        function debounce(callback, delay = 500) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(callback, delay);
        }
        
        // Vérifier après un délai lorsque l'utilisateur tape
        passwordInput.addEventListener('input', function() {
            hasStartedTyping = true; // Marquer que l'utilisateur a commencé à taper
            // Masquer immédiatement l'erreur pendant la saisie
            errorMessage.style.display = 'none';
            // Désactiver le bouton pendant la saisie
            submitBtn.disabled = true;
            debounce(checkPasswordValidation);
        });
        
        confirmInput.addEventListener('input', function() {
            hasStartedTyping = true; // Marquer que l'utilisateur a commencé à taper
            // Masquer immédiatement l'erreur pendant la saisie
            errorMessage.style.display = 'none';
            // Désactiver le bouton pendant la saisie
            submitBtn.disabled = true;
            debounce(checkPasswordMatch);
        });
        
        // Empêcher la soumission si les mots de passe ne correspondent pas
        form.addEventListener('submit', function(event) {
            // Pour la soumission, vérifier immédiatement sans debounce
            if (!checkPasswordMatch()) {
                event.preventDefault();
            }
        });
        
        // Pas de vérification initiale - attendre que l'utilisateur commence à taper
    });

    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = input.nextElementSibling;
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-feather', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-feather', 'eye');
        }
        feather.replace();
    }
</script>
@endsection