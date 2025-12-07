@extends('emails.base')

@section('header-title')
    Votre compte a été réactivé / Your account has been reactivated
@endsection

@section('content')
@php
    // URL par défaut (sans login_code)
    $loginUrlFr = url('/fr/login');
    $loginUrlEn = url('/en/login');

    // Si company_id est 66 ou 69 → ajouter le login_code
    if (isset($user->company_id) && in_array((string) $user->company_id, ['66', '69'])) {
        $loginUrlFr = url('/fr/login?login_code=NEM2505bc');
        $loginUrlEn = url('/en/login?login_code=NEM2505bc');
    }
@endphp

<div class="content" style="padding: 20px 0; border-bottom: 2px solid #1976d2; margin-bottom: 30px;">
    <h2>{{ __("other.bonjour", [], 'fr') }} {{ $user->fname }},</h2>
    
    <p>{{ __("other.nous_sommes_ravis_de_vous_accueillir", [], 'fr') }} ! {{ __("other.votre_compte_a_ete_reactive_avec_succes", [], 'fr') }}.</p>
    
    <p>{{ __("other.voici_vos_informations", [], 'fr') }} :</p>
    <ul>
        <li>{{ __("other.company_name", [], 'fr') }} : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'fr') }} : {{ $user->company->login_code }}</li>
        <li>{{ __("other.login", [], 'fr') }} : {{ $user->username }}</li>
    </ul>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlFr }}" class="button">{{ __("other.se_connecter_maintenant", [], 'fr') }}</a>
    </p>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{ __("mail_training.important", [], 'fr') }} :</p>
    </div>
</div>

<div class="content" style="padding: 20px 0;">
    <h2>{{ __("other.bonjour", [], 'en') }} {{ $user->fname }},</h2>
    
    <p>{{ __("other.nous_sommes_ravis_de_vous_accueillir", [], 'en') }} ! {{ __("other.votre_compte_a_ete_reactive_avec_succes", [], 'en') }}.</p>  

    <p>{{ __("other.voici_vos_informations", [], 'en') }} :</p>   
    <ul>
        <li>{{ __("other.company_name", [], 'en') }} : {{ $user->company->name }}</li>
        <li>{{ __("auth.login_code", [], 'en') }} : {{ $user->company->login_code }}</li>
        <li>{{ __("other.login", [], 'en') }} : {{ $user->username }}</li>
    </ul>

    <p style="text-align: center; margin-top: 30px;">
        <a href="{{ $loginUrlEn }}" class="button">{{ __("other.se_connecter_maintenant", [], 'en') }}</a>
    </p>

    <div style="background-color: #fff3e0; padding: 20px; border-radius: 8px; margin: 25px 0; border-left: 4px solid #f57c00;">
        <p style="color: #f57c00; font-weight: bold; margin: 0 0 15px 0; font-size: 16px;">{{ __("mail_training.important", [], 'en') }} :</p>
    </div>
</div>
@endsection