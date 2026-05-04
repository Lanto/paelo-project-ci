@extends('emails.base')

@section('header-title')
    Votre compte a été réactivé / Your account has been reactivated
@endsection

@section('content')
@php
    // URLs de connexion — login_code uniquement si la company a une connexion Azure active
    $loginCode = null;
    $userCompany = optional($user)->company ?? null;
    if ($userCompany && !empty($userCompany->login_code) && $userCompany->azureConnection && $userCompany->azureConnection->enabled) {
        $loginCode = $userCompany->login_code;
    }
    $loginSuffix = $loginCode ? '?login_code=' . $loginCode : '';
    $loginUrlFr = url('/fr/login' . $loginSuffix);
    $loginUrlEn = url('/en/login' . $loginSuffix);
@endphp

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>{{ __("other.bonjour", [], 'fr') }} {{ $user->fname }},</h2>
    
    <p>{{ __("other.nous_sommes_ravis_de_vous_accueillir", [], 'fr') }} ! {{ __("other.votre_compte_a_ete_reactive_avec_succes", [], 'fr') }}.</p>
    
    <p>{{ __("other.voici_vos_informations", [], 'fr') }} :</p>
    <ul>
        <li>{{ __("other.company_name", [], 'fr') }} : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'fr') }} : {{ $user->company->login_code }}</li>
        <li>{{ __("app.username", [], 'fr') }} : {{ $user->username }}</li>
        <li>{{ __("other.mot_de_passe", [], 'fr') }} : {{ $user->password_plain }}</li>
    </ul>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlFr }}" class="button">{{ __("other.se_connecter_maintenant", [], 'fr') }}</a>
    </p>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{ __("mail_training.important", [], 'fr') }} :</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">Veuillez utiliser votre mot de passe temporaire pour votre première connexion dans PAELO.</li>
            <li style="margin-bottom: 10px;">Veuillez faire une copie coller de votre mot de passe pour éviter les erreurs de frappe</li>
            <li style="margin-bottom: 10px;">On vous demandera de changer ce mot de passe et vous devez utiliser votre propre mot de passe pour les prochaines connexion dans PAELO.</li>
            <li>Merci et bon succès.</li>
        </ul>
    </div>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>{{ __("other.bonjour", [], 'en') }} {{ $user->fname }},</h2>
    
    <p>{{ __("other.nous_sommes_ravis_de_vous_accueillir", [], 'en') }} ! {{ __("other.votre_compte_a_ete_reactive_avec_succes", [], 'en') }}.</p>  

    <p>{{ __("other.voici_vos_informations", [], 'en') }} :</p>   
    <ul>
        <li>{{ __("other.company_name", [], 'en') }} : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'en') }} : {{ $user->company->login_code }}</li>
        <li>{{ __("app.username", [], 'en') }} : {{ $user->username }}</li>
        <li>{{ __("other.mot_de_passe", [], 'en') }} : {{ $user->password_plain }}</li>
    </ul>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlEn }}" class="button">{{ __("other.se_connecter_maintenant", [], 'en') }}</a>
    </p>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{ __("mail_training.important", [], 'en') }} :</p>
        <ul style="margin: 0; padding-left: 20px; color: #333;">
            <li style="margin-bottom: 10px;">Please use your temporary password for your first login in PAELO.</li>
            <li style="margin-bottom: 10px;">Please make a copy and paste of your password to avoid typing errors.</li>
            <li style="margin-bottom: 10px;">You will be asked to change this password and you must use your own password for future logins into PAELO.</li>
            <li>Thank you and good luck.</li>
        </ul>
    </div>
</div>
@endsection