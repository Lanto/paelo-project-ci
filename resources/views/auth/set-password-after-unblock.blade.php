@extends('layouts.app-guest')
@section('title', __('auth.set_personal_password'))
@section('content')
<style>
    #login-langue {
        margin-top: -30px;
        text-align: end;
    }
    
    /* Styles pour garantir que l'icône reste bien positionnée */
    .form-control-icon {
        position: absolute;
        z-index: 2;
        left: 0;
        top: 25px;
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
        padding-left: 40px !important;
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

    /* Lock and eye stay inside the password field */
    .password-input-wrap {
        position: relative;
    }
    .password-input-wrap .password-lock-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
        width: auto;
        height: auto;
        padding: 0;
        pointer-events: none;
        line-height: 0;
        color: #6c757d;
    }
    .password-input-wrap .password-lock-icon svg {
        width: 16px;
        height: 16px;
    }
    .password-input-wrap .form-control {
        padding-left: 38px !important;
        padding-right: 42px !important;
        background-image: none !important;
    }
    .password-input-wrap .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        z-index: 3;
        color: #6c757d;
    }
    #password-length-error,
    #password-digit-error,
    #password-match-error {
        display: none;
        position: static !important;
        padding-left: 0 !important;
    }
</style>

<div class="card-body">
    <div id="login-langue" class="dropdown nav-icon-hover-bg dark">
        <button class="dropdown-toggle btn btn-info" type="button" data-bs-toggle="dropdown" style="padding: 3px 10px;">
            <img src="{{ url('assets/images/flag/icon-flag-'.$locale.'.svg') }}" alt="monster-img" width="20px" height="20px" class="rounded-circle object-fit-cover round-20" />
            {{ __(strtoupper($locale)) }}
        </button>
        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
            <div class="message-body">
                @foreach ($langs as $lang)
                <a href="{{ url('/'.$lang->code.$uri) }}" class="d-flex align-items-center gap-2 px-4 dropdown-item">
                    <div class="position-relative">
                        <img src="{{ url('assets/images/flag/icon-flag-'.$lang->code.'.svg') }}" alt="monster-img" width="20px" height="20px" class="rounded-circle object-fit-cover round-20" />
                    </div>
                    <p class="mb-0 fs-3">&nbsp;{{ __($lang->name) }}</p>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    
    <div class="text-center mb-3">
        <img src="{{url('assets/images/favicon.svg')}}" height="100" class='mb-3'>
        <h3>{{ __('auth.set_personal_password') }}</h3>
        <p>{{ __('auth.set_personal_password_instructions') }}</p>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success text-center mb-4">
        {{ session('success') }}
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger text-center mb-4">
        {{ session('error') }}
    </div>
    @endif
    
    @if($errors->any())
    <div class="alert alert-danger text-center mb-4">
        <ul class="list-unstyled mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('unblock.set-password.store', ['locale' => $locale, 'user_id' => $user->id]) }}" id="set-password-form">
        @csrf
        
        <!-- Section 1: Security Question -->
        <div class="section mb-4">
            <h4 class="mb-3">{{ __('auth.security_information') }}</h4>
            
            <!-- Security Question -->
            <div class="form-group position-relative has-icon-left mb-4">
                <div class="position-relative">
                    <div class="form-control-icon">
                        <i data-feather="help-circle"></i>
                    </div>
                    <x-input-label for="security_question" :value="__('auth.security_question')" />
                    <select class="form-control @error('security_question') is-invalid @enderror" 
                        id="security_question" name="security_question" required>
                        <option value="">{{ __('auth.select_security_question') }}</option>
                        @foreach(App\Models\User::SECURITY_QUESTIONS as $key => $question)
                            <option value="{{ $key }}" {{ old('security_question') == $key ? 'selected' : '' }}>
                                {{ __('users.' . $question) }}
                            </option>
                        @endforeach
                    </select>
                    @error('security_question')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Security Answer -->
            <div class="form-group position-relative has-icon-left mb-4">
                <div class="position-relative">
                    <div class="form-control-icon">
                        <i data-feather="check-circle"></i>
                    </div>
                    <x-input-label for="security_answer" :value="__('auth.security_answer')" />
                    <x-text-input id="security_answer" class="block mt-1 w-full form-control @error('security_answer') is-invalid @enderror" 
                        type="text" name="security_answer" :value="old('security_answer')" required minlength="3" />
                    @error('security_answer')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Section 2: Password -->
        <div class="section">
            <h4 class="mb-3">{{ __('auth.new_password') }}</h4>

            <!-- Password -->
            <div class="form-group mb-4">
                <x-input-label for="password" :value="__('auth.password')" />
                <div class="password-input-wrap">
                    <span class="password-lock-icon" aria-hidden="true"><i data-feather="lock"></i></span>
                    <x-text-input id="password" class="block mt-1 w-full form-control @error('password') is-invalid @enderror" 
                        type="password" name="password" required autocomplete="new-password" minlength="8" onkeyup="checkPasswordValidation()" />
                    <i class="password-toggle" data-feather="eye" onclick="togglePassword('password')"></i>
                </div>
                <div id="password-length-error" class="invalid-feedback" style="display: none;">
                    <strong>{{ __('auth.password_min_8_chars') }}</strong>
                </div>
                <div id="password-digit-error" class="invalid-feedback" style="display: none;">
                    <strong>{{ __('auth.password_must_contain_digit') }}</strong>
                </div>
                @error('password')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-group mb-4">
                <x-input-label for="password_confirmation" :value="__('auth.confirm_password')" />
                <div class="password-input-wrap">
                    <span class="password-lock-icon" aria-hidden="true"><i data-feather="lock"></i></span>
                    <x-text-input id="password_confirmation" class="block mt-1 w-full form-control" 
                        type="password" name="password_confirmation" required autocomplete="new-password" onkeyup="checkPasswordMatch()" />
                    <i class="password-toggle" data-feather="eye" onclick="togglePassword('password_confirmation')"></i>
                </div>
                @error('password_confirmation')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
                <div id="password-match-error" class="text-danger mt-2" style="display: none;">{{ __('auth.passwords_do_not_match') }}</div>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary btn-block shadow-lg mt-3" id="submit-btn">
                {{ __('auth.set_password') }}
            </button>
        </div>
    </form>

    <div class="text-center mt-4">
        <p>
            <a href="{{ route('login', ['locale' => $locale]) }}" class="font-bold">
                <i data-feather="arrow-left"></i> {{ __('auth.back_to_login') }}
            </a>
        </p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const errorMessage = document.getElementById('password-match-error');
        const submitBtn = document.getElementById('submit-btn');
        const form = document.getElementById('set-password-form');

        let debounceTimer;
        let hasStartedTyping = false;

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

        // Désactiver le bouton par défaut
        submitBtn.disabled = true;

        // Fonction debounce pour attendre que l'utilisateur ait fini de taper
        function debounce(callback, delay = 500) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(callback, delay);
        }

        // Vérifier après un délai lorsque l'utilisateur tape
        passwordInput.addEventListener('input', function() {
            hasStartedTyping = true;
            errorMessage.style.display = 'none';
            submitBtn.disabled = true;
            debounce(checkPasswordValidation);
        });

        confirmInput.addEventListener('input', function() {
            hasStartedTyping = true;
            errorMessage.style.display = 'none';
            submitBtn.disabled = true;
            debounce(checkPasswordMatch);
        });

        // Empêcher la soumission si les mots de passe ne correspondent pas
        form.addEventListener('submit', function(event) {
            if (!checkPasswordMatch()) {
                event.preventDefault();
            }
        });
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
