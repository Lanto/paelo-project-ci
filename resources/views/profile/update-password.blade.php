@extends('layouts.app-bo')
@section('title',__('users.password_update'))
@section('content')
<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>{{ __('users.password_update') }}</h3>
                <p class="text-subtitle text-muted">{{ __('users.confirm_password_format') }}</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('password.update', $locale) }}">
                    @csrf
                    @method('put')

                    <div class="form-group position-relative has-icon-left mb-4">
                        <div class="position-relative">
                            <div class="form-control-icon">
                                <i data-feather="lock"></i>
                            </div>
                            <x-input-label for="update_password_current_password" value="{{ __('users.current_password') }}" />
                            <div class="input-group">
                                <x-text-input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password" />
                                <div class="input-group-append" style="margin-top: 3px;">
                                    <button class="btn toggle-password" type="button" data-target="update_password_current_password" aria-label="Toggle password visibility">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                            <path d="M8 1a7 7 0 0 1 7 8 7 7 0 0 1-14 0A7 7 0 0 1 8 1m0 15A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                            <path d="M8 4.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7M2 8a6 6 0 1 1 12 0A6 6 0 0 1 2 8" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-danger" />
                        </div>
                    </div>

                    <div class="form-group position-relative has-icon-left mb-4">
                        <div class="position-relative">
                            <div class="form-control-icon">
                                <i data-feather="lock"></i>
                            </div>
                            <x-input-label for="update_password_password" value="{{ __('users.new_password') }}" />
                            <div class="input-group">
                                <x-text-input
                                    id="update_password_password"
                                    name="password"
                                    type="password"
                                    class="form-control"
                                    autocomplete="new-password"
                                    minlength="8"
                                    onkeyup="checkPasswordValidation()" />

                                <div class="input-group-append" style="margin-top: 3px;">
                                    <button class="btn toggle-password"
                                        type="button"
                                        data-target="update_password_password"
                                        aria-label="Toggle password visibility">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            width="16" height="16"
                                            fill="currentColor"
                                            class="bi bi-eye"
                                            viewBox="0 0 16 16">
                                            <path d="M8 1a7 7 0 0 1 7 8 7 7 0 0 1-14 0A7 7 0 0 1 8 1m0 15A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                            <path d="M8 4.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7M2 8a6 6 0 1 1 12 0A6 6 0 0 1 2 8" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div id="password-requirements" class="form-text">
                                <small class="text-muted" style="color:red;">
                                    <i class="fas fa-info-circle"></i>
                                    {{ __('users.new_password_format') }} 
                                </small>
                            </div>
                            <div id="password-length-error" class="invalid-feedback" style="display: none;color:red">
                                <strong>Le mot de passe doit contenir au moins 8 caractères.</strong>
                            </div>
                            <div id="password-digit-error" class="invalid-feedback" style="display: none;color:red">
                                <strong>Le mot de passe doit contenir au moins 1 chiffre.</strong>
                            </div>
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>
                    </div>

                    <div class="form-group position-relative has-icon-left mb-4">
                        <div class="position-relative">
                            <div class="form-control-icon">
                                <i data-feather="lock"></i>
                            </div>
                            <x-input-label for="update_password_password_confirmation" value="{{ __('users.confirm_password') }}" />
                            <div class="input-group">
                                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" onkeyup="checkPasswordMatch()" />
                                <div class="input-group-append" style="margin-top: 3px;">
                                    <button class="btn toggle-password" type="button" data-target="update_password_password_confirmation" aria-label="Toggle password visibility">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                            <path d="M8 1a7 7 0 0 1 7 8 7 7 0 0 1-14 0A7 7 0 0 1 8 1m0 15A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                            <path d="M8 4.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7M2 8a6 6 0 1 1 12 0A6 6 0 0 1 2 8" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div id="password-match-error" class="text-danger mt-2" style="display: none;">{{ __('Passwords do not match') }}</div>
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>
                    </div>


                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.dashboard', $locale) }}" class="btn btn-secondary">{{ __('app.back') }}</a>
                        <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
                        @if (session('status') === 'password-updated')
                        <div class="alert alert-success">
                            {{ __('Saved.') }}
                        </div>
                        @endif

                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<style>
    /* Style pour le bouton de visibilité du mot de passe */
    .input-group {
        display: flex;
        width: 100%;
    }

    .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .input-group-append {
        display: flex;
    }

    .toggle-password {
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        border-color: #ced4da;
        background-color: #f8f9fa;
    }

    .toggle-password:hover {
        background-color: #e9ecef;
    }

    .toggle-password i {
        width: 16px;
        height: 16px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les boutons pour afficher/masquer le mot de passe
        const toggleButtons = document.querySelectorAll('.toggle-password');
        const passwordInput = document.getElementById('update_password_password');
        const confirmInput = document.getElementById('update_password_password_confirmation');
        const errorMessage = document.getElementById('password-match-error');
        const submitButton = document.querySelector('button[type="submit"]');
        let debounceTimer;
        let hasStartedTyping = false; // Variable pour suivre si l'utilisateur a commencé à taper

        // SVG pour l'icône "eye" (œil ouvert)
        const svgEye = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
            <path d="M8 1a7 7 0 0 1 7 8 7 7 0 0 1-14 0A7 7 0 0 1 8 1m0 15A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
            <path d="M8 4.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7M2 8a6 6 0 1 1 12 0A6 6 0 0 1 2 8"/>
        </svg>`;

        // SVG pour l'icône "eye-slash" (œil barré)
        const svgEyeSlash = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-slash" viewBox="0 0 16 16">
            <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
            <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
        </svg>`;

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
                return true;
            }

            // Vérifier d'abord la validation du mot de passe seulement si l'utilisateur a commencé à taper
            if (hasStartedTyping) {
                const passwordErrors = validatePassword(passwordInput.value);
                if (passwordErrors.length > 0) {
                    submitButton.disabled = true;
                    return false;
                }
            }

            if (passwordInput.value !== confirmInput.value) {
                errorMessage.style.display = 'block';
                submitButton.disabled = true;
                return false;
            } else {
                errorMessage.style.display = 'none';
                submitButton.disabled = false;
                return true;
            }
        }

        // Fonction debounce pour attendre que l'utilisateur ait fini de taper
        function debounce(callback, delay = 500) {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(callback, delay);
        }

        // Gestionnaire d'événements pour la validation du mot de passe
        passwordInput.addEventListener('input', function() {
            hasStartedTyping = true; // Marquer que l'utilisateur a commencé à taper
            // Désactiver le bouton pendant la saisie
            submitButton.disabled = true;
            // Masquer l'erreur pendant la saisie
            errorMessage.style.display = 'none';
            // Vérifier après un délai
            debounce(checkPasswordValidation);
        });

        // Gestionnaire d'événements pour la correspondance des mots de passe
        confirmInput.addEventListener('input', function() {
            hasStartedTyping = true; // Marquer que l'utilisateur a commencé à taper
            // Désactiver le bouton pendant la saisie
            submitButton.disabled = true;
            // Masquer l'erreur pendant la saisie
            errorMessage.style.display = 'none';
            // Vérifier après un délai
            debounce(checkPasswordMatch);
        });

        // Gestion des boutons toggle pour afficher/masquer le mot de passe
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordField = document.getElementById(targetId);

                // Changer le type de l'input
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    this.innerHTML = svgEyeSlash;
                } else {
                    passwordField.type = 'password';
                    this.innerHTML = svgEye;
                }
            });
        });

        // Empêcher la soumission si les mots de passe ne correspondent pas
        document.querySelector('form').addEventListener('submit', function(event) {
            if (!checkPasswordMatch()) {
                event.preventDefault();
            }
        });

        // Pas de vérification initiale - attendre que l'utilisateur commence à taper
    });
</script>
@endsection