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


{{-- 🌐 Sélecteur de langue (toujours visible) --}}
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

{{-- 🏢 Logo et titre --}}
<div class="text-center mb-3">
    <img src="{{url('assets/images/favicon.svg')}}" height="100" class='mb-3'>
    <h3>{{ __('auth.login') }}</h3>
</div>

{{-- ⚠️ TOUS LES MESSAGES D'ERREUR — sous le logo, fond rouge --}}

{{-- Message email relié à plusieurs comptes --}}
@if($errors->has('duplicate_email'))
<div class="alert text-center mb-3" style="font-weight: bold; background-color: #dc3545; color: #fff; border: none; border-radius: 5px;">
    <i class="ti ti-alert-triangle fs-5"></i><br>
    {{ $errors->first('duplicate_email') }}
</div>
@endif

{{-- Message licence expirée --}}
@if($errors->has('company_disabled') && $errors->first('company_disabled') === 'licence_expired')
<div class="alert text-center mb-3" style="font-weight: bold; background-color: #dc3545; color: #fff; border: none; border-radius: 5px;">
    <i class="ti ti-alert-circle fs-5"></i><br>
    {{ __('auth.licence_expired_message') }}
</div>
@endif

{{-- Message problème technique / maintenance --}}
@if($errors->has('company_disabled') && $errors->first('company_disabled') === 'technical_problem')
<div class="alert text-center mb-3" style="font-weight: bold; background-color: #dc3545; color: #fff; border: none; border-radius: 5px;">
    <i class="ti ti-alert-circle fs-5"></i><br>
    {{ __('auth.technical_problem_message') }}
</div>
@endif

{{-- Message fermeture temporaire --}}
@if($errors->has('company_disabled') && $errors->first('company_disabled') === 'temporary_shutdown')
<div class="alert text-center mb-3" style="font-weight: bold; background-color: #dc3545; color: #fff; border: none; border-radius: 5px;">
    <i class="ti ti-alert-circle fs-5"></i><br>
    ⚠️ {{ __('auth.temporary_shutdown_message') }} ⚠️
</div>
@endif

{{-- �🔐 AFFICHAGE DU FORMULAIRE COMPLET --}}
{{-- Visible si : mode full form activé (standard ou company avec code, sauf NEM2505bc) --}}
@if($showFullForm)
<div class="card-body">
    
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
                <x-text-input id="input_code" class="block mt-1 w-full form-control" type="text" name="input_code" :value="old('input_code') ?? $currentLoginCode" required autofocus autocomplete="organization" />
                <x-input-error :messages="$errors->get('code')" class="mt-2 form-control" />
            </div>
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
            </div>
        </div>

        <!-- Invalid credentials -->
        @if($errors->has('company_id') || $errors->has('username') || $errors->has('password'))
        <div class="border border-danger p-2 text-center text-danger mt-3 mb-3 fw-bold font-weight-bold text-blink">
            {{ __('auth.invalid_credentials') }}
        </div>
        @endif

        <!-- Account Locked Error Message -->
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

        <!-- Forgot password & Contact -->
        <div class="text-center">
            @if (Route::has('password.request'))
            <span class="text-center" style="color: red; font-weight: bold;">
                {{ __('auth.forgot_your_password', [
                    'forgot' => '<a href="' . route('password.request', ['locale' => app()->getLocale()]) . '">' . __('auth.click_here') . '</a>'
                ]) }}
            </span>
            <a class="underline text-sm text-gray-600 text-gray-400 hover:text-gray-900 hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-gray-800" href="{{ route('password.request', ['locale' => app()->getLocale()]) }}">
                {{ __('auth.click_here') }}
            </a>
            @endif
        </div>

        <div class="text-center">
            @if (Route::has('password.request'))
            <span class="text-center" style="color: red; font-weight: bold;">
                {{ __('auth.having_issues', [
                    'forgot' => '<a href="' . route('password.request', ['locale' => app()->getLocale()]) . '">' . __('auth.click_here') . '</a>'
                ]) }}
            </span>
            <a class="underline text-sm text-gray-600 text-gray-400 hover:text-gray-900 hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-gray-800" href="{{ route('contact.create', ['locale' => app()->getLocale()]) }}">
                {{ __('auth.click_here_contact') }}
            </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class='form-check clearfix my-4'>
            <div class="clearfix">
                <x-primary-button class="ms-4 btn btn-primary float-right">
                    {{ __('auth.log_in') }}
                </x-primary-button>
            </div>
        </div>
    </form>

    {{-- Message de migration --}}
    @if($showMigrationMessage)
        <div class="alert alert-info migration-message" id="migrationMessage">
            <h4>{{ __('auth.welcome_title') }}</h4>
            <p>{{ __('auth.auto_redirect') }}</p>
            <p><strong>{{ __('auth.action_required_title') }}</strong><br>
                {{ __('auth.action_required_text') }}
            </p>
            <p><strong>{{ __('auth.how_to_connect_title') }}</strong><br>
                {{ __('auth.step_1') }}<br>
                {{ __('auth.step_2') }}<br>
                {{ __('auth.step_3') }}<br>
                {{ __('auth.step_4') }}
            </p>
            <p><strong>{{ __('auth.reassurance_title') }}</strong><br>
                {{ __('auth.reassurance_text') }}
            </p>
            <p>{{ __('auth.thanks') }}</p>
        </div>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const message = @json(__('auth.migration_alert')); 
                alert(message);
            });
        </script>
    @endif

</div>

{{-- Script toggle password (uniquement si formulaire affiché) --}}
@if($showFullForm)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordInput = document.getElementById(targetId);
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    this.innerHTML = '<i data-feather="eye-off"></i>';
                } else {
                    passwordInput.type = 'password';
                    this.innerHTML = '<i data-feather="eye"></i>';
                }
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            });
        });
    });
</script>
@endif
@endif {{-- Fin $showFullForm --}}


{{-- 🔵 BOUTON MICROSOFT SSO --}}
{{-- Visible si : SSO activé (NEM2505bc OU autre company avec code valide) --}}
@if($showMicrosoftSSO)
    {{-- Séparateur uniquement si le formulaire est aussi affiché --}}
    @if($showFullForm)
    <div class="divider">
        <div class="divider-text">{{ __('auth.or') }}</div>
    </div>
    @endif
    
    <div class="col-12 mt-3" style="margin-bottom: 10px;">
        <a href="{{ route('sso.redirect', ['locale' => app()->getLocale()]) }}" 
           class="d-flex align-items-center justify-content-center" 
           role="button"
           style="padding: 12px; border: 2px solid #0078d4; border-radius: 8px; background-color: #fff; color: #0078d4; font-weight: 600; text-decoration: none;">
            <img src="{{ url('assets/images/logos/microsoft_logo.svg') }}" 
                 alt="Microsoft Logo" 
                 style="width: 30px; height: 30px; margin-right: 12px;">
            {{ __('app.login_as_microsoft') }}
        </a>
    </div>
@endif

@endsection