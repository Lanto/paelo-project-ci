@extends('layouts.app-guest')
@section('title', __('auth.login'))
@section('content')
<style>
    .migration-message {
        background-color: #d1ecf1;
        border-color: #bee5eb;
        color: #0c5460;
        padding: 20px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .migration-message h4 {
        margin-top: 0;
        color: #0c5460;
    }

    .migration-message p {
        margin-bottom: 10px;
        line-height: 1.5;
    }

    #login-langue {
        margin-top: -30px;
        text-align: end;
    }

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
        margin-top: 2px;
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

    /* Style pour les messages d'erreur */
    .error-message-red {
        color: #ff0000 !important;
        font-weight: bold !important;
        font-size: 14px !important;
    }

    .error-message-red li {
        color: #ff0000 !important;
        font-weight: bold !important;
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
        <h3>{{ __('auth.login') }}</h3>
    </div>

    @if($errors->has('status'))
    <div class="alert alert-warning text-center mb-4" style="font-weight: bold; color: #000;">
        {{ $errors->first('status') }}
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success text-center mb-4" style="font-weight: bold; color: #115e39; background-color: #d4edda; border-color: #c3e6cb; padding: 15px; border-radius: 5px;">
        <i data-feather="check-circle" style="width: 24px; height: 24px; margin-right: 10px; vertical-align: middle;"></i>
        {{ session('success') }}
    </div>
    @endif

    @if(session('status'))
    <div class="alert alert-success text-center mb-4" style="font-weight: bold; color: #115e39; background-color: #d4edda; border-color: #c3e6cb; padding: 15px; border-radius: 5px;">
        <i data-feather="check-circle" style="width: 24px; height: 24px; margin-right: 10px; vertical-align: middle;"></i>
        {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('login', ['locale' => app()->getLocale()]) }}">
        @csrf

        <!-- Company code -->
        <div class="form-group position-relative has-icon-left">
            <div class="position-relative">
                <div class="form-control-icon">
                    <i data-feather="key"></i>
                </div>
                <x-input-label for="input_code" :value="__('auth.login_code')" />
                <x-text-input id="input_code" class="block mt-1 w-full form-control" type="text" name="input_code" :value="old('input_code')" required autofocus autocomplete="off" />
                <x-input-error :messages="$errors->get('code')" class="mt-2 form-control" />

            </div>
            <!-- <x-input-error :messages="$errors->get('company_id')" class="mt-2 form-control text-danger" /> -->
        </div>

        <!-- Email or Username -->
        <div class="form-group position-relative has-icon-left">
            <div class="position-relative">
                <div class="form-control-icon">
                    <i data-feather="user"></i>
                </div>
                <x-input-label for="input_type" :value="__('auth.email_or_username')" />
                <x-text-input id="input_type" class="block mt-1 w-full form-control" type="text" name="input_type" :value="old('input_type')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 form-control" />

            </div>
            <!-- <x-input-error :messages="$errors->get('username')" class="mt-2 form-control text-danger" /> -->
        </div>

        <!-- Password -->
        <div class="form-group position-relative has-icon-left">
            <div class="position-relative">
                <div class="form-control-icon" style="z-index: 4;">
                    <i data-feather="lock"></i>
                </div>
                <x-input-label for="password" :value="__('auth.password')" />
                <div class="input-group">
                    <x-text-input id="password" class="block mt-1 w-full form-control"
                        type="password"
                        name="password"
                        autocomplete="current-password" />
                    <div class="input-group-append" style="margin-top: 3px;">
                        <button class="btn toggle-password" type="button" data-target="password" aria-label="Toggle password visibility">
                            <i data-feather="eye"></i>
                        </button>
                    </div>
                </div>
                <!-- <x-input-error :messages="$errors->get('password')" class="mt-2 form-control" /> -->
            </div>
        </div>

        <!-- Invalid credentials -->
        @if($errors->has('company_id') || $errors->has('username') || $errors->has('password'))
        <div class="border border-danger p-2 text-center text-danger mt-3 mb-3 fw-bold font-weight-bold text-blink">
            {{ __('auth.invalid_credentials') }}
        </div>
        @endif

        <!-- Account Locked Error Message avec le bouton "Je suis bloqué" -->
        @if($errors->has('password') && (strpos($errors->first('password'), 'account has been locked') !== false || strpos($errors->first('password'), 'compte a été verrouillé') !== false))
        <div class="alert alert-danger text-center mt-4 mb-4" style="font-weight: bold; color: #fff;">
            {{ $errors->first('password') }}

            <div class="mt-3">
                <a href="{{ route('unblock.account', ['locale' => app()->getLocale()]) }}" class="btn btn-light">
                    <i data-feather="alert-circle"></i> {{ __('auth.i_am_blocked') }}
                </a>
            </div>
        </div>
        @endif


        <div class="text-center">
            @if (Route::has('password.request'))
            <span class="text-center" style=" color: red; font-weight: bold;">
                {{ __('auth.forgot_your_password', [
                    'forgot' => '<a href="' . route('password.request', ['locale' => 'fr']) . '">' . __('auth.click_here') . '</a>'
                ]) }}
            </span>
            <a class="underline text-sm text-gray-600 text-gray-400 hover:text-gray-900 hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-gray-800" href="{{ route('password.request', ['locale' => 'fr']) }}">
                {{ __('auth.click_here') }}
            </a>
            @endif
        </div>

        <div class="text-center">
            @if (Route::has('password.request'))
            <span class="text-center" style="color: red; font-weight: bold;">
                {{ __('auth.having_issues', [
                    'forgot' => '<a href="' . route('password.request', ['locale' => 'fr']) . '">' . __('auth.click_here') . '</a>'
                ]) }}
            </span>
            <a class="underline text-sm text-gray-600 text-gray-400 hover:text-gray-900 hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-gray-800" href="{{ route('contact.create', ['locale' => 'fr']) }}">
                {{ __('auth.click_here_contact') }}
            </a>
            @endif
        </div>

        <!-- Remember Me -->
        <div class='form-check clearfix my-4'>
            <div class="block mt-1 checkbox float-left" style="display: none;">
                <label for="remember" class="inline-flex items-center">
                    <input id="remember" type="checkbox" name="remember" class="rounded bg-gray-900 border-gray-300 border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500  focus:ring-indigo-600   focus:ring-offset-gray-800">
                    <span class="ms-2 text-sm text-gray-600 text-gray-400">{{ __('auth.remember_me') }}</span>
                </label>
            </div>

            <div class="clearfix">
                <x-primary-button class="ms-4 btn btn-primary float-right">
                    {{ __('auth.log_in') }}
                </x-primary-button>
            </div>
        </div>
    </form>
  
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les boutons pour afficher/masquer le mot de passe
        const toggleButtons = document.querySelectorAll('.toggle-password');

        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordInput = document.getElementById(targetId);

                // Changer le type de l'input
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    this.innerHTML = '<i data-feather="eye-off"></i>';
                } else {
                    passwordInput.type = 'password';
                    this.innerHTML = '<i data-feather="eye"></i>';
                }

                // Réinitialiser les icônes Feather
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            });
        });
    });
</script>

{{-- Message de migration --}}
@if($showMigrationMessage)
    <div class="alert alert-info migration-message" id="migrationMessage">
        <h4>🔄 Bienvenue sur la nouvelle version de PAELO!</h4>
        <p>Vous avez été automatiquement redirigé vers notre nouvelle application PAELO, suite à la mise en service officielle de la nouvelle plateforme. 🎉</p>
        
        <p><strong>⚠️ Action requise pour accéder à votre compte :</strong><br>
        Avant de vous connecter pour la première fois, vous devez réinitialiser votre mot de passe.</p>
        
        <p><strong>👉 Étapes à suivre :</strong><br>
        Cliquez sur « J'ai oublié mon mot de passe »<br>
        1. Sélectionnez votre compagnie<br>
        2. Entrez votre nom d'utilisateur utilisé dans l'ancienne application<br>
        3. Vous recevrez ensuite un lien de réinitialisation par courriel pour créer un nouveau mot de passe et accéder à votre compte.</p>
        
        <p><strong>🔐 Important :</strong><br>
        Cette étape est obligatoire, car pour des raisons de sécurité, PAELO ne conserve jamais les mots de passe complets des utilisateurs. Il est donc techniquement impossible de transférer les mots de passe vers la nouvelle plateforme.</p>
        
        <p><strong>🗂️ Rassurez-vous :</strong><br>
        Toutes les autres données (formations, progression, groupes, etc.) ont bien été migrées. Vous devriez retrouver l'ensemble de votre contenu et historique comme dans l'ancienne application.</p>
        
        <p>Merci de votre confiance et bienvenue dans votre nouvelle expérience PAELO!</p>
    </div>
@endif

{{-- Script pour afficher le popup --}}
@if($showMigrationMessage)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Afficher le popup avec le message complet
        alert("🔄 Bienvenue sur la nouvelle version de PAELO!\n\nVous avez été automatiquement redirigé vers notre nouvelle application PAELO, suite à la mise en service officielle de la nouvelle plateforme. 🎉\n\n⚠️ Action requise pour accéder à votre compte :\nAvant de vous connecter pour la première fois, vous devez réinitialiser votre mot de passe.\n\n👉 Étapes à suivre :\nCliquez sur « J’ai oublié mon mot de passe »\n1-Sélectionnez votre compagnie\n2-Entrez votre nom d'utilisateur utilisé dans l'ancienne application\n3-Vous recevrez ensuite un lien de réinitialisation par courriel pour créer un nouveau mot de passe et accéder à votre compte.\n\n🔐 Important :\nCette étape est obligatoire, car pour des raisons de sécurité, PAELO ne conserve jamais les mots de passe complets des utilisateurs. Il est donc techniquement impossible de transférer les mots de passe vers la nouvelle plateforme.\n\n🗂️ Rassurez-vous : toutes les autres données (formations, progression, groupes, etc.) ont bien été migrées. Vous devriez retrouver l'ensemble de votre contenu et historique comme dans l'ancienne application.\n\nMerci de votre confiance et bienvenue dans votre nouvelle expérience PAELO!");
    });
</script>
@endif

@if (isset($showMicrosoftSSO) && $showMicrosoftSSO)
<div class="divider">
    <div class="divider-text">{{ __('auth.or') }}</div>
</div>
<div class="col-12 mt-3" style="margin-bottom: 10px;">
    <a href="{{ route('sso.redirect', ['locale' => app()->getLocale()]) }}" 
       class="d-flex align-items-center justify-content-center" 
       role="button">
        <img src="{{ url('assets/images/logos/microsoft_logo.svg') }}" 
             alt="Microsoft Logo" 
             style="width: 50px; height: 50px;">
        
        {{ __('app.login_as_microsoft') }}
    </a>
</div>
@endif
@endsection