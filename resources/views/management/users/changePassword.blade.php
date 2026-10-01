@extends('layouts.app-guest')
@section('title', __('auth.rester_password'))
@section('content')
<style>
    .password-input-wrap {
        position: relative;
    }
    .password-input-wrap .password-field-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 3;
        color: #6c757d;
        pointer-events: none;
        line-height: 1;
    }
    .password-input-wrap .form-control {
        padding-left: 38px;
        padding-right: 42px;
        background-image: none !important;
    }
    .password-input-wrap .password-visibility-toggle {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        width: 42px;
        border: 0;
        background: transparent;
        color: #6c757d;
        z-index: 3;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: none;
    }
    #password-length-error,
    #password-digit-error,
    #password-match-message {
        position: static !important;
        padding-left: 0 !important;
        margin-top: 0.35rem;
        width: 100%;
    }
</style>
<div class="container-fluid">
    <div class="row justify-content-center">
        {{-- <div class="col-md-8"> --}}
            {{-- <div class="card"> --}}
                <div class="card-header">
                    <h4 class="mb-0">{{ __('auth.change_password') }}</h4>
                </div>

                <div class="card-body">
                    <div class="alert alert-info">
                        <h5 class="mb-2">{{ __('auth.welcome_paelo') }}</h5>
                        <p class="mb-0">{{ __('auth.change_password_security') }}</p>
                    </div>
                    <div class="row">
                      
                        <div class="col-md-12">
                            <form method="POST" action="{{ route('users.updatePassword', ['locale' => app()->getLocale(), 'id' => $user->id]) }}">
                                @csrf

                                <div class="form-group mb-3">
                                    <label for="old_password">{{ __('auth.old_password') }}</label>
                                    <div class="password-input-wrap">
                                        <span class="password-field-icon" aria-hidden="true"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control @error('old_password') is-invalid @enderror" 
                                            id="old_password" name="old_password_display" value="{{ $user->password_plain }}" disabled>
                                        <button class="btn password-visibility-toggle" type="button" onclick="togglePassword('old_password')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <input type="hidden" name="old_password" value="{{ $user->password_plain }}">
                                    @error('old_password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="new_password">{{ __('auth.new_password') }}</label>
                                    <div class="password-input-wrap">
                                        <span class="password-field-icon" aria-hidden="true"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                            id="new_password" name="new_password" required onkeyup="checkPasswordMatch()" minlength="8">
                                        <button class="btn password-visibility-toggle" type="button" onclick="togglePassword('new_password')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div id="password-requirements" class="form-text">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> 
                                            {{ __('users.new_password_format') }}
                                        </small>
                                    </div>
                                    <div id="password-length-error" class="invalid-feedback" style="display: none;">
                                        <strong>{{ __('auth.password_min_8_chars') }}</strong>
                                    </div>
                                    <div id="password-digit-error" class="invalid-feedback" style="display: none;">
                                        <strong>{{ __('auth.password_must_contain_digit') }}</strong>
                                    </div>
                                    @error('new_password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="confirm_password">{{ __('auth.confirm_password') }}</label>
                                    <div class="password-input-wrap">
                                        <span class="password-field-icon" aria-hidden="true"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control @error('confirm_password') is-invalid @enderror" 
                                            id="confirm_password" name="confirm_password" required onkeyup="checkPasswordMatch()">
                                        <button class="btn password-visibility-toggle" type="button" onclick="togglePassword('confirm_password')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div id="password-match-message" class="invalid-feedback" style="display: none;">
                                        <strong>{{ __('auth.passwords_do_not_match') }}</strong>
                                    </div>
                                    @error('confirm_password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="security_question">{{ __('auth.security_question') }}</label>
                                    <select class="form-control @error('security_question') is-invalid @enderror" 
                                        id="security_question" name="security_question" required>




                                        <option value="">{{ __('auth.select_security_question') }}</option>
                                        @foreach(App\Models\User::SECURITY_QUESTIONS as $key => $question)
                                            <option value="{{ $key }}">{{ __('users.' . $question) }}</option>
                                        @endforeach
                                    </select>
                                    @error('security_question')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="security_answer">{{ __('auth.security_answer') }}</label>
                                    <input type="text" class="form-control @error('security_answer') is-invalid @enderror" 
                                        id="security_answer" name="security_answer" required>
                                    @error('security_answer')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('auth.save') }}
                                    </button>
                                    <a href="{{ route('logout', ['locale' => app()->getLocale()]) }}" class="btn btn-danger">
                                        {{ __('auth.logout') }}
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            {{-- </div> --}}
        {{-- </div> --}}
    </div>
</div>

@push('scripts')
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    let debounceTimer;
    let hasStartedTyping = false; // Variable pour suivre si l'utilisateur a commencé à taper

    window.togglePassword = function(fieldId) {
        const field = document.getElementById(fieldId);
        const button = field.nextElementSibling;
        const icon = button.querySelector('i');
        
        if (field.type === "password") {
            field.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    };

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

    window.checkPasswordMatch = function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            const message = document.getElementById('password-match-message');
            const lengthError = document.getElementById('password-length-error');
            const digitError = document.getElementById('password-digit-error');
            const submitButton = document.querySelector('button[type="submit"]');
            
            let hasErrors = false;

            // Valider le nouveau mot de passe seulement si l'utilisateur a commencé à taper
            if (hasStartedTyping) {
                const passwordErrors = validatePassword(newPassword.value);
                
                // Masquer tous les messages d'erreur
                lengthError.style.display = 'none';
                digitError.style.display = 'none';
                newPassword.classList.remove('is-invalid');
                
                // Afficher les erreurs de validation du mot de passe
                if (passwordErrors.includes('length')) {
                    lengthError.style.display = 'block';
                    newPassword.classList.add('is-invalid');
                    hasErrors = true;
                }
                
                if (passwordErrors.includes('digit')) {
                    digitError.style.display = 'block';
                    newPassword.classList.add('is-invalid');
                    hasErrors = true;
                }
            }

            // Vérifier la correspondance des mots de passe seulement si l'utilisateur a commencé à taper
            if (hasStartedTyping && newPassword.value.length >= 3 && confirmPassword.value.length >= 3) {
                if (newPassword.value !== confirmPassword.value) {
                    message.style.display = 'block';
                    confirmPassword.classList.add('is-invalid');
                    hasErrors = true;
                } else {
                    message.style.display = 'none';
                    confirmPassword.classList.remove('is-invalid');
                }
            } else {
                message.style.display = 'none';
                confirmPassword.classList.remove('is-invalid');
            }

            // Désactiver le bouton de soumission s'il y a des erreurs
            submitButton.disabled = hasErrors;
        }, 500); // Attendre 500ms après la dernière frappe
    };

    // Marquer que l'utilisateur a commencé à taper
    document.getElementById('new_password').addEventListener('input', function() {
        hasStartedTyping = true;
    });

    document.getElementById('confirm_password').addEventListener('input', function() {
        hasStartedTyping = true;
    });
});
</script>
@endpush
@endsection 